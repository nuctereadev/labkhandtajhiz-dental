<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\VercelRuntime;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $items = $model::orderBy($config['order'] ?? 'id')->paginate(20);

        return view('admin.resources.index', compact('config', 'resource', 'items'));
    }

    public function create(string $resource)
    {
        return view('admin.resources.form', [
            'config' => $this->config($resource),
            'resource' => $resource,
            'item' => null,
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $model::create($this->payload($request, $config));

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' اضافه شد.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);

        return view('admin.resources.form', [
            'config' => $config,
            'resource' => $resource,
            'item' => $config['model']::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $config['model']::findOrFail($id)->update($this->payload($request, $config, $id));

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' ذخیره شد.');
    }

    public function destroy(string $resource, int $id)
    {
        $config = $this->config($resource);
        $config['model']::findOrFail($id)->delete();

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' حذف شد.');
    }

    private function config(string $resource): array
    {
        $config = config('admin.resources.'.$resource);
        abort_if($config === null, 404);

        return $config;
    }

    private function payload(Request $request, array $config, ?int $id = null): array
    {
        $request->validate($this->rules($config));
        $data = [];

        foreach ($config['fields'] as $key => $field) {
            $type = $field['type'];

            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                    $name = $key.'-'.uniqid().'.'.$ext;

                    if (VercelRuntime::isVercel() || ! is_writable(public_path('images'))) {
                        $uploadDir = VercelRuntime::tmpRoot().'/uploads';
                        if (! is_dir($uploadDir)) {
                            @mkdir($uploadDir, 0777, true);
                        }
                        $file->move($uploadDir, $name);
                    } else {
                        $file->move(public_path('images'), $name);
                    }

                    $data[$key] = $name;
                }
                continue;
            }

            if ($type === 'relation') {
                $data[$key] = $request->filled($key) ? (int) $request->input($key) : null;
                continue;
            }

            if ($type === 'select') {
                $value = $request->input($key);
                if ($value === null || trim((string) $value) === '') {
                    continue;
                }
                $data[$key] = $value;
                continue;
            }

            $raw = $request->input($key);

            if ($type === 'number') {
                if ($raw === null || trim((string) $raw) === '') {
                    continue;
                }
                $data[$key] = (int) en_num((string) $raw);
                continue;
            }

            if ($type === 'money') {
                $digits = preg_replace('/\D/', '', en_num((string) $raw));

                if ($digits === '') {
                    if (! empty($field['required'])) {
                        $data[$key] = 0;
                    } elseif ($key === 'old_price' || $key === 'discount') {
                        $data[$key] = null;
                    }
                    continue;
                }

                $data[$key] = (int) $digits;
                continue;
            }

            if ($key === 'rating' && trim((string) $raw) === '') {
                continue;
            }

            $data[$key] = match ($type) {
                'bool' => $request->boolean($key),
                default => $raw,
            };
        }

        return $data;
    }

    private function rules(array $config): array
    {
        $rules = [];
        foreach ($config['fields'] as $key => $field) {
            $required = ! empty($field['required']);

            $rules[$key] = match ($field['type']) {
                'bool' => ['boolean'],
                'number' => ['nullable', 'integer'],
                'relation' => ['nullable', 'integer'],
                'money' => array_filter([$required ? 'required' : 'nullable', 'string', 'max:30']),
                'image' => ['nullable', 'image', 'max:4096'],
                'select' => ['nullable', 'string', 'in:'.implode(',', array_keys($field['options']))],
                default => array_filter([
                    $required ? 'required' : 'nullable',
                    'string',
                    'max:20000',
                ]),
            };
        }

        return $rules;
    }
}

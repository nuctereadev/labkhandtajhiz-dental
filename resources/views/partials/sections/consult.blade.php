<!-- consult -->
<section class="consult" id="consult">
<div>
<h3>{{ setting('consult_title') }}</h3>
<p>{{ setting('consult_text') }}</p>
</div>
<div>
<div style="font-size:12px;color:#aeb9d4">{{ setting('consult_online') }}</div>
<a class="phone" href="tel:{{ setting('phone', '02191005500') }}">{{ setting('phone_display', '۰۲۱-۹۱۰۰۵۵۰۰') }}</a>
</div>
<div class="acts">
<button class="btn" style="background:#1f2c47;color:#fff;border:1.5px solid #33415f" data-toast="گفت‌وگوی واتس‌اپ در نسخه نهایی فروشگاه وصل می‌شود.">{{ setting('consult_whatsapp', 'گفت‌وگوی واتس‌اپ') }}</button>
<a class="btn" href="{{ route('order.track') }}">{{ setting('consult_track', '▣ پیگیری سفارش') }}</a>
</div>
</section>

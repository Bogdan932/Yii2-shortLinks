<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'ShortLinks';

$createUrl = Url::to(['links/create']);
$baseUrl   = Yii::$app->request->hostInfo . '/';

$this->registerJsFile(
    'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js',
    ['position' => \yii\web\View::POS_HEAD]
);

$this->registerJs(<<<JS
document.getElementById('shorten-form').addEventListener('submit', async function (e) {
    e.preventDefault();

    const originalUrl = document.getElementById('original-url').value.trim();
    const csrfToken   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const errorEl     = document.getElementById('url-error');
    const resultEl    = document.getElementById('result');
    const qrEl        = document.getElementById('qr-code');

    errorEl.textContent = '';
    resultEl.classList.add('d-none');
    qrEl.innerHTML = '';

    const body = new URLSearchParams({ originalUrl });

    try {
        const response = await fetch('{$createUrl}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-Token': csrfToken,
            },
            body: body.toString(),
        });

        const data = await response.json();

        if (!response.ok) {
            const messages = Object.values(data.errors).flat();
            errorEl.textContent = messages.join(' ');
            return;
        }

        const shortLink = '{$baseUrl}' + data.shortUrl;

        document.getElementById('short-link').href        = shortLink;
        document.getElementById('short-link').textContent = shortLink;

        new QRCode(qrEl, { text: shortLink, width: 200, height: 200 });

        resultEl.classList.remove('d-none');
    } catch (err) {
        errorEl.textContent = 'Something went wrong. Please try again.';
    }
});
JS);
?>

<div class="site-index">
    <div class="row justify-content-center mt-5">
        <div class="col-md-7">
            <h2 class="mb-4 text-center">Shorten a URL</h2>

            <form id="shorten-form">
                <div class="input-group mb-1">
                    <input
                        id="original-url"
                        type="url"
                        class="form-control form-control-lg"
                        placeholder="https://example.com/very/long/url"
                        required
                    >
                    <button type="submit" class="btn btn-primary btn-lg">OK</button>
                </div>
                <div id="url-error" class="text-danger small mb-3"></div>
            </form>

            <div id="result" class="card text-center mt-4 d-none">
                <div class="card-body">
                    <h5 class="card-title mb-3">Your short link</h5>
                    <a id="short-link" href="#" target="_blank" class="fs-5 fw-semibold"></a>
                    <div id="qr-code" class="d-flex justify-content-center mt-4"></div>
                </div>
            </div>
        </div>
    </div>
</div>

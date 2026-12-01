<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Sholat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', system-ui, sans-serif;
            background: #fff7ff;
            display: flex;
            justify-content: center;
        }
        .app {
            width: 100%;
            max-width: 520px;
            min-height: 100vh;
            background: #fff7ff;
            color: #2b2340;
            position: relative;
        }
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
            z-index: 30;
        }
        .drawer {
            position: fixed;
            top: 0; left: 0;
            width: 272px; height: 100%;
            background: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            color: #f9fafb;
            transform: translateX(-100%);
            transition: transform 0.2s ease;
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            z-index: 40;
            border-right: 1px solid rgba(255,255,255,0.06);
            box-shadow: 4px 0 24px rgba(0,0,0,0.2);
        }
        .drawer.open { transform: translateX(0); }
        .drawer-backdrop.open { opacity: 1; pointer-events: auto; }
        .drawer-header { display: flex; align-items: center; margin-bottom: 20px; }
        .drawer-logo { width: 50px; height: 50px; border-radius: 999px; overflow: hidden; margin-right: 10px; }
        .drawer-logo img { width: 100%; height: 100%; object-fit: contain; }
        .drawer-user-name { font-size: 0.95rem; font-weight: 600; }
        .drawer-user-role { font-size: 0.78rem; opacity: 0.75; }
        .drawer-divider { height: 1px; background: #4b5563; margin: 16px 0; }
        .drawer-menu { list-style: none; padding: 0; margin: 0; flex: 1; }
        .drawer-menu-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; color: #94a3b8; margin-bottom: 10px; padding-left: 14px; }
        .drawer-item { margin-bottom: 12px; }
        .drawer-link {
            display: flex; align-items: center;
            padding: 12px 14px; border-radius: 999px;
            color: inherit; text-decoration: none;
            font-size: 0.9rem; transition: background 0.15s ease;
        }
        .drawer-link span.icon { width: 26px; display: inline-flex; justify-content: center; align-items: center; margin-right: 12px; }
        .drawer-link span.icon i { font-size: 1.05rem; color: #e2e8f0 !important; }
        .drawer-link:hover { background: rgba(148,163,184,0.18); }
        .drawer-link.active { background: rgba(148,163,184,0.15); }
        .drawer-footer { font-size: 0.78rem; opacity: 0.7; margin-top: 12px; }
        .header { display: flex; align-items: center; padding: 16px 16px 10px; justify-content: space-between; }
        .left-header { display: flex; align-items: center; gap: 12px; }
        .burger { width: 28px; border: none; background: transparent; padding: 0; cursor: pointer; }
        .burger span { display: block; height: 3px; border-radius: 999px; background: #7c3aed; margin-bottom: 5px; }
        .title { font-size: 1.1rem; font-weight: 600; color: #a855f7; }
        .status { display: inline-flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 600; color: #64748b; }
        .dot { width: 9px; height: 9px; border-radius: 999px; background: #22c55e; box-shadow: 0 0 0 4px rgba(34,197,94,0.12); }
        .mode-switch {
            display: flex;
            gap: 8px;
            padding: 0 16px 12px;
        }
        .mode-btn {
            flex: 1;
            border: 1px solid #e9d5ff;
            background: #fff;
            color: #7c3aed;
            border-radius: 999px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }
        .mode-btn.active {
            background: #a855f7;
            border-color: #a855f7;
            color: #fff;
        }
        .content { padding: 0; }
        .panel { display: none; }
        .panel.active { display: block; }
        .scanner-wrap {
            position: relative;
            width: 100%;
            height: calc(100vh - 148px);
            background: #000;
            overflow: hidden;
        }
        #video {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }
        #canvas { display: none; }
        .scan-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .scan-box {
            position: relative;
            width: min(78vw, 78vh, 400px);
            height: min(78vw, 78vh, 400px);
        }
        .scan-box::before,
        .scan-box::after,
        .scan-box .c3,
        .scan-box .c4 {
            content: '';
            position: absolute;
            width: 32px; height: 32px;
            border-color: #a855f7;
            border-style: solid;
        }
        .scan-box::before  { top: 0;    left: 0;    border-width: 4px 0 0 4px; }
        .scan-box::after   { top: 0;    right: 0;   border-width: 4px 4px 0 0; }
        .scan-box .c3      { bottom: 0; left: 0;    border-width: 0 0 4px 4px; }
        .scan-box .c4      { bottom: 0; right: 0;   border-width: 0 4px 4px 0; }
        .scan-line {
            position: absolute;
            left: 4px; right: 4px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #a855f7, transparent);
            animation: scanline 2s linear infinite;
        }
        @keyframes scanline {
            0%   { top: 4px;   opacity: 1; }
            90%  { top: calc(100% - 6px); opacity: 1; }
            100% { top: calc(100% - 6px); opacity: 0; }
        }
        .hint {
            padding: 10px 4px;
            font-size: 0.9rem;
            color: #6b607f;
            text-align: center;
            background: #fff7ff;
        }
        .rfid-wrap {
            min-height: calc(100vh - 148px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 20px 40px;
            gap: 18px;
            background: radial-gradient(circle at top, #f3e8ff 0%, #fff7ff 55%, #fff7ff 100%);
        }
        .rfid-card {
            width: min(88vw, 360px);
            background: #fff;
            border: 1px solid #edd9ff;
            border-radius: 24px;
            padding: 28px 22px;
            text-align: center;
            box-shadow: 0 16px 40px rgba(168, 85, 247, 0.12);
        }
        .rfid-icon {
            width: 88px; height: 88px;
            margin: 0 auto 16px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: linear-gradient(180deg, #f3e8ff, #ede9fe);
            color: #7c3aed;
            font-size: 2rem;
            position: relative;
        }
        .rfid-icon::after {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 999px;
            border: 2px solid rgba(168, 85, 247, 0.25);
            animation: pulse 1.6s ease-out infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.9); opacity: 1; }
            100% { transform: scale(1.25); opacity: 0; }
        }
        .rfid-card h2 {
            margin: 0 0 8px;
            font-size: 1.15rem;
            color: #5b21b6;
        }
        .rfid-card p {
            margin: 0 0 18px;
            font-size: 0.9rem;
            color: #6b607f;
            line-height: 1.45;
        }
        #rfidInput {
            width: 100%;
            border: 1.5px solid #e9d5ff;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 1.05rem;
            font-family: inherit;
            text-align: center;
            letter-spacing: 0.04em;
            outline: none;
            background: #faf5ff;
        }
        #rfidInput:focus {
            border-color: #a855f7;
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.12);
        }
        .rfid-note {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 12px;
        }
        @media (min-width: 960px) {
            body { justify-content: flex-start; }
            .app { max-width: none; width: calc(100% - 272px); margin-left: 272px; }
            .drawer { position: fixed; transform: translateX(0); }
            .drawer-backdrop { display: none; }
            .burger { display: none; }
        }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <div class="left-header">
            <button class="burger" id="drawerToggle" type="button" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="title" id="pageTitle">Presensi Sholat</div>
        </div>
        <div class="status" id="status">
            <span class="dot"></span>
            <span>Ready</span>
        </div>
    </div>

    <div class="mode-switch" role="tablist" aria-label="Mode scan">
        <button type="button" class="mode-btn active" id="btnModeQr" data-mode="qr">
            <i class="fas fa-qrcode"></i> QR
        </button>
        <button type="button" class="mode-btn" id="btnModeRfid" data-mode="rfid">
            <i class="fas fa-id-card"></i> RFID
        </button>
    </div>

    <div class="content">
        <div class="panel active" id="panelQr">
            <div class="scanner-wrap">
                <video id="video" autoplay playsinline muted></video>
                <canvas id="canvas"></canvas>
                <div class="scan-overlay">
                    <div class="scan-box">
                        <div class="c3"></div>
                        <div class="c4"></div>
                        <div class="scan-line"></div>
                    </div>
                </div>
            </div>
            <div class="hint" id="hint">Arahkan kamera ke QR Code</div>
        </div>

        <div class="panel" id="panelRfid">
            <div class="rfid-wrap">
                <div class="rfid-card">
                    <div class="rfid-icon"><i class="fas fa-wifi" style="transform: rotate(90deg);"></i></div>
                    <h2>Siap tap kartu</h2>
                    <p>Tempelkan kartu RFID ke reader. Nomor kartu akan terisi otomatis.</p>
                    <input type="text" id="rfidInput" autocomplete="off"
                           inputmode="numeric" enterkeyhint="done"
                           placeholder="Menunggu kartu..." tabindex="0">
                    <div class="rfid-note">Reader keyboard wedge · tekan Enter juga bisa</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="drawer-backdrop" id="drawerBackdrop"></div>
<aside class="drawer" id="drawer">
    <div class="drawer-header">
        <div class="drawer-logo">
            <img src="{{ asset('logo.png') }}" alt="Logo">
        </div>
        <div>
            <div class="drawer-user-name">{{ session('user.username', '-') }}</div>
            <div class="drawer-user-role">User</div>
        </div>
    </div>
    <div class="drawer-divider"></div>
    <div class="drawer-menu-label">Presensi Sholat</div>
    <ul class="drawer-menu">
        <li class="drawer-item">
            <a href="{{ route('presensi-sholat.qr') }}" class="drawer-link active">
                <span class="icon"><i class="fas fa-qrcode"></i></span>
                <span>Presensi Sholat</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi-haid.qr') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-qrcode"></i></span>
                <span>Presensi Haid</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi.log-marifah') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-rectangle-list"></i></span>
                <span>Log Marifah</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi.log-presensi') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-square-check"></i></span>
                <span>Log Presensi</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi.kelola') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-arrows-rotate"></i></span>
                <span>Kelola Presensi</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi.rekap-sholat') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-chart-simple"></i></span>
                <span>Rekap Sholat</span>
            </a>
        </li>
        <li class="drawer-item">
            <a href="{{ route('presensi.account.ganti-password') }}" class="drawer-link">
                <span class="icon"><i class="fas fa-gear"></i></span>
                <span>Account Controls</span>
            </a>
        </li>
        <li class="drawer-item">
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="drawer-link" style="width:100%;text-align:left;border:none;background:transparent;color:inherit;cursor:pointer;font-size:inherit;font-family:inherit;padding:12px 14px;">
                    <span class="icon"><i class="fas fa-right-from-bracket"></i></span>
                    <span>Log Out</span>
                </button>
            </form>
        </li>
    </ul>
    <div class="drawer-footer">App Ver : 1.2.2</div>
</aside>

<script>
    const toggleBtn = document.getElementById('drawerToggle');
    const backdrop  = document.getElementById('drawerBackdrop');
    const drawer    = document.getElementById('drawer');
    function closeDrawer() { drawer.classList.remove('open'); backdrop.classList.remove('open'); }
    toggleBtn.addEventListener('click', function() {
        drawer.classList.contains('open') ? closeDrawer() : (drawer.classList.add('open'), backdrop.classList.add('open'));
    });
    backdrop.addEventListener('click', closeDrawer);

    const statusEl = document.getElementById('status');
    const hintEl   = document.getElementById('hint');
    const video    = document.getElementById('video');
    const canvas   = document.getElementById('canvas');
    const rfidInput = document.getElementById('rfidInput');
    const panelQr   = document.getElementById('panelQr');
    const panelRfid = document.getElementById('panelRfid');
    const btnModeQr = document.getElementById('btnModeQr');
    const btnModeRfid = document.getElementById('btnModeRfid');

    let mode = 'qr';
    let stream    = null;
    let rafId     = null;
    let isPosting = false;
    let isScanning = false;
    let mirrorX = true;
    let rotated180 = false;
    let rfidBuffer = '';
    let rfidTimer = null;

    function setStatus(text, isReady) {
        var c = isReady ? '#22c55e' : '#f59e0b';
        var s = isReady ? '34,197,94' : '245,158,11';
        statusEl.innerHTML = '<span class="dot" style="background:' + c + ';box-shadow:0 0 0 4px rgba(' + s + ',0.12)"></span><span>' + text + '</span>';
    }

    function applyVideoOrientation() {
        var parts = [];
        if (mirrorX) parts.push('scaleX(-1)');
        if (rotated180) parts.push('rotate(180deg)');
        video.style.transform = parts.length ? parts.join(' ') : 'none';
    }

    function tick() {
        if (!isScanning || mode !== 'qr') return;
        if (video.readyState === video.HAVE_ENOUGH_DATA) {
            var w = video.videoWidth;
            var h = video.videoHeight;
            canvas.width  = w;
            canvas.height = h;
            var ctx = canvas.getContext('2d');
            ctx.save();
            if (mirrorX && rotated180) {
                ctx.translate(w, h);
                ctx.scale(-1, -1);
            } else if (mirrorX) {
                ctx.translate(w, 0);
                ctx.scale(-1, 1);
            } else if (rotated180) {
                ctx.translate(w, h);
                ctx.rotate(Math.PI);
            }
            ctx.drawImage(video, 0, 0, w, h);
            ctx.restore();
            var imageData = ctx.getImageData(0, 0, w, h);
            var code = jsQR(imageData.data, imageData.width, imageData.height, { inversionAttempts: 'attemptBoth' });
            if (code && code.data) {
                onScanSuccess(code.data);
                return;
            }
        }
        rafId = requestAnimationFrame(tick);
    }

    async function startScanner() {
        if (stream || mode !== 'qr') return;
        setStatus('Starting...', false);
        hintEl.textContent = 'Meminta izin kamera...';

        var attempts = [
            { video: { facingMode: { exact: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } } },
            { video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } } },
            { video: { facingMode: 'environment' } },
            { video: true }
        ];

        var lastErr = null;
        for (var i = 0; i < attempts.length; i++) {
            try {
                stream = await navigator.mediaDevices.getUserMedia(attempts[i]);
                lastErr = null;
                break;
            } catch (err) {
                lastErr = err;
            }
        }

        if (!stream) {
            setStatus('Camera blocked', false);
            hintEl.textContent = 'Izin kamera ditolak.';
            Swal.fire({
                icon: 'error',
                title: 'Izin Kamera Ditolak',
                html: 'Klik ikon <b>kunci/kamera</b> di address bar, pilih <b>Izinkan</b>, lalu refresh.',
                confirmButtonColor: '#a855f7'
            });
            return;
        }

        video.srcObject = stream;
        applyVideoOrientation();
        video.play();
        isScanning = true;
        setStatus('Ready', true);
        hintEl.textContent = 'Arahkan kamera belakang ke QR Code';
        rafId = requestAnimationFrame(tick);
    }

    function stopScanner() {
        isScanning = false;
        if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
        if (stream) {
            stream.getTracks().forEach(function(t){ t.stop(); });
            stream = null;
        }
        video.srcObject = null;
    }

    function focusRfidInput(clearValue) {
        if (mode !== 'rfid') return;
        if (clearValue) rfidInput.value = '';
        setTimeout(function() {
            rfidInput.focus({ preventScroll: true });
        }, 30);
    }

    function setMode(next) {
        if (next === mode) return;
        mode = next;
        btnModeQr.classList.toggle('active', mode === 'qr');
        btnModeRfid.classList.toggle('active', mode === 'rfid');
        panelQr.classList.toggle('active', mode === 'qr');
        panelRfid.classList.toggle('active', mode === 'rfid');

        if (mode === 'qr') {
            setStatus('Ready', true);
            hintEl.textContent = 'Arahkan kamera belakang ke QR Code';
            startScanner();
        } else {
            stopScanner();
            setStatus('Ready', true);
            focusRfidInput(true);
        }
    }

    btnModeQr.addEventListener('click', function() { setMode('qr'); });
    btnModeRfid.addEventListener('click', function() { setMode('rfid'); });

    rfidInput.addEventListener('keydown', function(e) {
        if (mode !== 'rfid' || isPosting) return;
        if (e.key !== 'Enter') return;
        e.preventDefault();
        var val = (rfidInput.value || '').trim();
        if (!val) return;
        onScanSuccess(val);
    });

    // Cadangan: reader kadang mengirim karakter saat fokus hilang
    document.addEventListener('keypress', function(e) {
        if (mode !== 'rfid' || isPosting) return;
        if (e.target === rfidInput) return;
        if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable)) return;
        if (e.key === 'Enter') {
            var val = (rfidBuffer || rfidInput.value || '').trim();
            rfidBuffer = '';
            if (val) onScanSuccess(val);
            return;
        }
        if (e.key && e.key.length === 1) {
            rfidBuffer += e.key;
            rfidInput.value = rfidBuffer;
            clearTimeout(rfidTimer);
            rfidTimer = setTimeout(function() { rfidBuffer = ''; }, 120);
        }
    });

    document.addEventListener('click', function(e) {
        if (mode !== 'rfid') return;
        if (e.target.closest('button, a, .swal2-container, .drawer, .mode-switch')) return;
        focusRfidInput(false);
    });

    function friendlyScanError(msg, nokartu) {
        var m = String(msg || '').trim();
        var card = String(nokartu || '').trim();
        if (/^QR\s*SALAH$/i.test(m) || /kartu tidak terdaftar/i.test(m)) {
            if (mode === 'rfid') {
                return card
                    ? ('Kartu RFID tidak terdaftar: ' + card)
                    : 'Kartu RFID tidak terdaftar atau tidak valid.';
            }
            return card
                ? ('QR/kartu tidak terdaftar: ' + card)
                : 'QR/kartu tidak terdaftar atau tidak valid.';
        }
        return m || 'Presensi gagal.';
    }

    async function onScanSuccess(decodedText) {
        if (isPosting) return;
        var nokartu = (decodedText || '').trim();
        if (!nokartu) return;

        isPosting = true;
        isScanning = false;
        if (rafId) { cancelAnimationFrame(rafId); rafId = null; }

        setStatus('Processing...', false);
        if (mode === 'qr') {
            hintEl.textContent = 'Terbaca: ' + nokartu + ' (mengirim...)';
        } else {
            rfidInput.value = nokartu;
            rfidInput.blur();
        }

        try {
            var res = await fetch(@json(route('presensi-sholat.post-sholat')), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ nokartu: nokartu })
            });

            var json = {};
            try { json = await res.json(); } catch(e) {}

            if (res.ok && json.ok) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: json.message || 'Presensi sholat berhasil.',
                    confirmButtonColor: '#a855f7',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            } else {
                var rawMsg = (json && json.message) ? String(json.message) : ('Presensi gagal (HTTP ' + res.status + ').');
                var errMsg = friendlyScanError(rawMsg, nokartu);
                await Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: errMsg,
                    confirmButtonColor: '#a855f7',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }
        } catch(e) {
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal mengirim data. Coba lagi.',
                confirmButtonColor: '#a855f7',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            });
        } finally {
            isPosting = false;
            rfidBuffer = '';
            setStatus('Ready', true);
            if (mode === 'qr') {
                hintEl.textContent = 'Arahkan kamera belakang ke QR Code';
                isScanning = true;
                rafId = requestAnimationFrame(tick);
            } else {
                focusRfidInput(true);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var params = new URLSearchParams(window.location.search);
        var initial = (params.get('mode') || 'qr').toLowerCase() === 'rfid' ? 'rfid' : 'qr';
        if (initial === 'rfid') {
            mode = 'qr';
            setMode('rfid');
        } else {
            startScanner();
        }
    });
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Book Reader Eksklusif</title>
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            width: 100%;
            height: 100%;
            background: #111827;
            color: #fff;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }
        body {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none;
            -webkit-tap-highlight-color: transparent;
        }

        .watermark-layer {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            pointer-events: none;
            z-index: 30;
            opacity: 0.12;
            transform: rotate(-18deg);
            font-size: 22px;
            font-weight: bold;
            color: #f87171;
            letter-spacing: 1px;
        }

        .reader-container {
            position: relative;
            z-index: 10;
            text-align: center;
            width: min(760px, 88vw);
        }

        .book-page {
            background: rgba(255,255,255,0.04);
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.35);
        }

        .book-page img {
            display: block;
            width: 100%;
            max-height: 76vh;
            object-fit: contain;
            border-radius: 8px;
            pointer-events: none;
        }

        .navigation-controls {
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }

        .navigation-controls button {
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .navigation-controls button:hover {
            background: #1d4ed8;
        }

        #page-info {
            min-width: 160px;
            text-align: center;
            font-weight: 600;
            color: #e5e7eb;
        }
    </style>
</head>
<body oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
    <div class="watermark-layer">
        <span>{{ $pembeli['nama'] }} ({{ $pembeli['email'] }})</span>
        <span>{{ $pembeli['nama'] }} ({{ $pembeli['email'] }})</span>
        <span>{{ $pembeli['nama'] }} ({{ $pembeli['email'] }})</span>
    </div>

    <div class="reader-container">
        <div class="book-page">
            <img src="{{ $book['cover'] }}" alt="Halaman Buku" id="current-page" draggable="false">
        </div>

        <div class="navigation-controls">
            <button type="button" onclick="prevPage()">Sebelumnya</button>
            <span id="page-info">Halaman 1 dari 3</span>
            <button type="button" onclick="nextPage()">Selanjutnya</button>
            <button type="button" onclick="zoomOut()">-</button>
            <button type="button" onclick="zoomIn()">+</button>
        </div>
    </div>

    <script>
        const totalPages = 3;
        let currentPageNum = 1;
        let zoomLevel = 1;

        function updatePage() {
            const img = document.getElementById('current-page');
            const baseUrl = '{{ asset("storage/books/buku-1/page-1.svg") }}';
            const clean = baseUrl.replace('/page-1.svg', '');
            img.src = `${clean}/page-${currentPageNum}.svg`;
            document.getElementById('page-info').innerText = `Halaman ${currentPageNum} dari ${totalPages}`;
            img.style.transform = `scale(${zoomLevel})`;
            img.style.transformOrigin = 'center center';
        }

        function nextPage() {
            if (currentPageNum < totalPages) {
                currentPageNum += 1;
                updatePage();
            }
        }

        function prevPage() {
            if (currentPageNum > 1) {
                currentPageNum -= 1;
                updatePage();
            }
        }

        function zoomIn() {
            if (zoomLevel < 1.8) {
                zoomLevel = Number((zoomLevel + 0.1).toFixed(1));
                document.getElementById('current-page').style.transform = `scale(${zoomLevel})`;
            }
        }

        function zoomOut() {
            if (zoomLevel > 0.8) {
                zoomLevel = Number((zoomLevel - 0.1).toFixed(1));
                document.getElementById('current-page').style.transform = `scale(${zoomLevel})`;
            }
        }

        document.addEventListener('keydown', function (event) {
            const blocked = ['F12', 'PrintScreen', 'Meta', 'Control', 'Alt'];
            if (blocked.includes(event.key)) {
                event.preventDefault();
                return false;
            }

            if ((event.ctrlKey || event.metaKey) && ['s', 'p', 'c', 'u', 'i', 'j'].includes(event.key.toLowerCase())) {
                event.preventDefault();
                alert('Aksi ini dilarang demi keamanan hak cipta e-book!');
                return false;
            }
        });

        window.addEventListener('blur', function () {
            document.body.style.filter = 'saturate(0.8)';
        });
    </script>
</body>
</html>
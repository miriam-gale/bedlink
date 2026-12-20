// assets/js/qr-sheet.js (Mimi): draws one QR picture in every .qr-code box on manage/qr.php,
// from the address in its data-qr attribute, and wires up the Print button.
// Uses qrcode() from assets/js/vendor/qrcode.js (MIT licence, Kazuhiko Arase).
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.qrcode !== 'function') return;   // library missing: the bed names still print

        document.querySelectorAll('.qr-code[data-qr]').forEach(function (box) {
            const qr = window.qrcode(0, 'M');               // 0 = pick the size automatically, M = medium error repair
            qr.addData(box.dataset.qr);
            qr.make();
            box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
        });

        const printBtn = document.getElementById('qr-print');
        if (printBtn) printBtn.addEventListener('click', function () { window.print(); });
    });
})();

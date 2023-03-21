<body onload="printOut()">
    <div style="text-align: center">
        <div id="qrcode" style="display: table; margin: 0 auto;"></div>
        <p>{{ $inventory->item_name }}</p>
    </div>
    <script src="{{ asset('assets/js/easy.qrcode.js') }}"></script>
    <script>
        var qrcode = new QRCode("qrcode", {
            text: "{{ route('inventory.detail', $inventory->inventory_number) }}",
            width: 200,
            height: 200,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H,
            logo: "{{ asset('logo/logo_bulet.png') }}",
            logoWidth: undefined,
            logoHeight: undefined,
            logoBackgroundColor: '#ffffff',
            logoBackgroundTransparent: false
        });

        var lama = 1000;
        t = null;

        function printOut() {
            window.print();
            t = setTimeout("self.close()", lama);
        }
    </script>
</body>
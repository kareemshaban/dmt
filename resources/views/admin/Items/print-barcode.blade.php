<!DOCTYPE html>
<html>
<head>
    <title>Print Barcode</title>
    <style>
        @page {
            size: 37mm 12mm;  /* Exact sticker size */
            margin: 0;
        }

      @media print {
    html, body {
        width: 37mm;
        height: 12mm;
        margin: 0;
        padding: 0;
        overflow: hidden;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: flex-start; /* Or remove entirely to align to top */
    }

    .barcode {

            text-align: center;
            width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
            display: block
            border: solid 1px #000; /* Optional: border for visual reference */
    }

    .barcode img {
         display: block;
        margin: 0 auto; /* Center the image horizontally */
        max-width: 100%;
        height: auto;
    }

    .barcode p {
        font-size: 7px;
        margin: 0;
        padding: 0;
    }
}


        /* Also style for screen preview (optional) */
        body {
            width: 37mm;
            height: 12mm;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="barcode" style="text-align: center">
    <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($item->barcode, 'C128', 2, 30) }}"
         alt="barcode"
         style="display:block; margin:0 auto ;" />
        <p>{{ $item->barcode }}</p>
    </div>

</body>
</html>

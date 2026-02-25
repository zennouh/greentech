<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>رفع ملف PDF</title>
</head>
<body>
    <h1>رفع ملف PDF</h1>

    <!-- عرض رسالة نجاح أو خطأ -->
    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('pdf.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="pdf" accept="application/pdf">
        <button type="submit">رفع PDF</button>
    </form>

    @if(isset($pdfPath))
        <h2>عرض PDF:</h2>
        <embed src="{{ asset('storage/' . $pdfPath) }}" type="application/pdf" width="600" height="400">
    @endif
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Ada Kendala - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 90%;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .quote-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            opacity: 0.8;
        }
        .quote-text {
            font-style: italic;
            font-size: 1.4rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .quote-author {
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
            display: block;
        }
        .btn-home {
            background: white;
            color: #764ba2;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            background: #f8f9fa;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="quote-icon">
            <i class="fas fa-quote-left"></i>
        </div>
        
        @php
            $quotes = [
                ["text" => "Kesuksesan bukanlah akhir, kegagalan bukanlah fatal: keberanian untuk melanjutkanlah yang terpenting.", "author" => "Winston Churchill"],
                ["text" => "Jangan pernah menyerah pada mimpi hanya karena waktu yang dibutuhkan untuk mencapainya. Waktu akan berlalu juga.", "author" => "Earl Nightingale"],
                ["text" => "Satu-satunya cara untuk melakukan pekerjaan hebat adalah dengan mencintai apa yang Anda lakukan.", "author" => "Steve Jobs"],
                ["text" => "Pendidikan adalah senjata paling ampuh yang bisa kau gunakan untuk mengubah dunia.", "author" => "Nelson Mandela"],
                ["text" => "Kesempatan besar sering kali datang menyamar sebagai kemalangan atau kekalahan sementara.", "author" => "Napoleon Hill"],
                ["text" => "Hambatan tidak bisa menghentikan Anda. Jika Anda menabrak tembok, jangan berbalik dan menyerah. Cari tahu cara memanjatnya, melewatinya, atau mengitarinya.", "author" => "Michael Jordan"]
            ];
            $randomQuote = $quotes[array_rand($quotes)];
        @endphp

        <div class="quote-text">
            "{{ $randomQuote['text'] }}"
        </div>
        <span class="quote-author">— {{ $randomQuote['author'] }}</span>

        <div class="mt-4">
            <p class="small opacity-75 mb-4">Mohon maaf, sistem sedang mengalami kendala teknis sejenak. Silakan coba kembali beberapa saat lagi.</p>
            <a href="{{ url('/') }}" class="btn-home">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    @vite('resources/css/app.css')
    <title>Portofolio</title>
</head>

<body class=" h-[200vh] bg-[#0F0E0E]">
    <nav
        class="fixed z-9999 top-0 left-0 w-full h-[107px]  flex flex-col items-center justify-center gap-[10px] text-[#ECC5CB] ">
        <div class="flex w-[1150px] items-center justify-between ">
            <h2 class="text-[24px] ">MY PORTOFOLIO</h2>
            <div class="flex w-[580px] text-[20px] items-center justify-between">
                <a href="">Home</a>
                <a href="">About Me</a>
                <a href="">Portofolio</a>
                <a href="">Contact Me</a>
            </div>

        </div>
        <div class="w-[1078px] h-[4px] bg-[#803D3B]"></div>
    </nav>
    <div class="relative flex flex-col w-[100vw] h-[100vh] items-center justify-center bg-cover bg-center bg-no-repeat"
        style="background-image: url('http://127.0.0.1:8001/image/hero-image.jpg');">

        <!-- Gradient hanya di bawah -->
        <div class="absolute bottom-0 left-0 right-0 h-[30%] bg-gradient-to-t from-[#0F0E0E] to-transparent"></div>
        <div class="flex 0 w-[1162px] h-[270px] items-center justify-between">
            <!-- ini hug (ngikut isi text) -->
            <div class=" text-[#E4C59E]">
                <h2 class="text-[40px] font-fira">
                    Hi! <br>
                    I am Daffa, a web Developer <br>
                    who live in Indonesia
                </h2>
            </div>

            <!-- ini fill (isi penuh parent sisa ruang) -->
            <div class="h-full items-center justify-center">
            </div>
        </div>

    </div>
    </div>


</body>

</html>

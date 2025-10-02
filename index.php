<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="head-bar">
        <div class="head-title">
            <h1>Testimonial</h1>
            <p style="color: gray;">Don't just take our word for it - see what actual users of our service have to say
                about their experience
            </p>
        </div>
        <div class="head-arrow">
            <button class="btn next" id="leftbtn"><span class="material-symbols-outlined" style="transform: rotateY(180deg); color:white;">
                    arrow_forward
                </span></button>
            <button class="btn prev" id="rightbtn"><span class="material-symbols-outlined" style="color:white;">
                    arrow_forward
                </span></button>
        </div>
    </div>
    <div class="main-content" id="main-content">
        <?php for ($j = 0; $j < 9; $j++): ?>
            <div class="card-gw">
                <p style="text-align: center; font-size:20px; padding: 5px">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam iusto, culpa commodi odit ab similique blanditiis accusamus quisquam obcaecati maxime harum asperiores porro suscipit inventore, exercitationem eos, doloremque veniam pariatur! Suscipit necessitatibus blanditiis quo nisi nam distinctio voluptas odio, deserunt explicabo cum vitae reiciendis natus nostrum, maxime animi quae aperiam!</p>
                <div class="stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="material-symbols-outlined" style="color: yellow;">
                            star
                        </span>
                    <?php endfor; ?>
                </div>
                <img src="https://avatars.pfptown.com/008/thumb-512-minion-6038.webp" alt="">
                <h4 style="margin-top: 15px; font-weight:600">Mbahoon</h4>
                <p style="font-size: 20px;">Photografer</p>
            </div>
        <?php endfor; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        const main_content = document.getElementById('main-content');
        const leftbtn = document.getElementById('leftbtn');
        const rightbtn = document.getElementById('rightbtn');
        let num = 1;
        rightbtn.onclick = function() {
            if (num == 1) {} else {
                main_content.style.transform += 'translateX(+290px)';
                num--;
            }
        }
        leftbtn.onclick = function() {
            if (num == 8) {} else {
                main_content.style.transform += 'translateX(-290px)';
                num += 1;
            }

        }
    </script>
</body>


</html>
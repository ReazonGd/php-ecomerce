<!-- hero section -->
<section class="hero container flex mobile-col-reverse">
    <div class="w-full flex-col" style="margin-bottom: 4rem;">
        <h1>Toko Komputer, KOMP JAYA</h1>
        <p>sedia PC, Router, Monitor, Aksesoris</p>

        <br>
        <div class="flex">
            <a class="btn active">Lihat Katalog</a>
            <a class="btn outline">Hubungi</a>
        </div>
    </div>
    <div class="w-full">
        <img class="image" src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="">
    </div>
</section>

<!-- catalog -->

<section class="container">
    <h3 class="text-center">Katalog toko</h3>
    <br>
    <div class="" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 5px">
        <!-- card template -->
        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <div class="catalog-card">
                <a href="/browse?category=komputer">
                    <div class="cover">
                        <img src="https://images.pexels.com/photos/18304033/pexels-photo-18304033.jpeg" alt="">
                    </div>
                    <div class="text-center w-full">
                        <b class="">komputer</b>
                    </div>
                </a>
            </div>
        <?php } ?>
    </div>
</section>
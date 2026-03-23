<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopco</title>
</head>

<body style="margin:0; font-family: Arial, sans-serif;">

<div style="background:black; color:white; padding:10px; text-align:center;">
    <?php the_field('announcement_banner'); ?>
</div>

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 20px;
    border-bottom:1px solid #eee;
">
    <!-- Left Icons -->
    <div style="display:flex; gap:15px; align-items:center;">
    <!-- Menu Icon -->
     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>

    <!-- Logo -->
        <div style="
            font-weight:900;
            font-size:20px;
            letter-spacing:-1px;
        ">
            SHOP.CO
        </div>
    </div>

    <!-- Right Icons -->
    <div style="display:flex; gap:15px; align-items:center;">

        <!-- Search Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>

        <!-- Cart Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>

        <!-- Profile Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user-round-icon lucide-circle-user-round"><path d="M18 20a6 6 0 0 0-12 0"/><circle cx="12" cy="10" r="4"/><circle cx="12" cy="12" r="10"/></svg>

    </div>

</div>

<?php $image = get_field('hero_image'); ?>

<div style="
    background-image: url('<?php echo $image['url']; ?>');
    background-size: cover;
    background-position: center;
    padding: 60px 20px;
    border-radius: 15px; 
">

    <div style="max-width: 340px;">

        <h1 style="
            font-size: 32px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 10px;
        ">
            <?php the_field('hero_heading'); ?>
        </h1>

        <p style="
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 20px;
            color: rgb(117, 163, 163);
        ">
            <?php the_field('hero_subheading'); ?>
        </p>

        <a href="<?php the_field('button_link'); ?>" 
           style="
           display:inline-block;
           background:black;
           color:white;
           padding:12px 25px;
           border-radius:25px;
           text-decoration:none;
           font-weight:600;
        ">
           <?php the_field('button_text'); ?>
        </a>

    </div>

</div>

<div style="
    background:black;
    color:white;
    padding:15px 10px;
    display:flex;
    justify-content: center;
    gap: 20px;
    flex-wrap:wrap;
    align-items:center;
">

    <span style="letter-spacing:2px;">VERSACE</span>

    <span style="font-weight:300; letter-spacing:1px;">ZARA</span>

    <span style="font-family:serif; font-weight:700;">GUCCI</span>

    <span style="font-family:serif; font-weight:900;">PRADA</span>

    <span style="font-weight:500;">Calvin Klein</span>

</div>

<div style="padding:20px;">

    <h2 style="
        text-align:center;
        font-weight:900;
        margin-bottom:20px;
        margin-top: 28px;
    ">
        NEW ARRIVALS
    </h2>

    <div style="
        display:flex;
        gap:48px;
    ">

        <div style="
            display:flex;
            flex-direction:column;
        ">

            <?php $img1 = get_field('product_1_image'); ?>
            <img src="<?php echo $img1['url']; ?>" 
                style="
                    width:100%;
                    height:45vw;
                    max-height:220px;
                    border-radius:10px;
                    background-color:#d9d9d9;
                    padding:8px;
                " />

            <p style="font-weight:600; margin-top:10px;">
                <?php the_field('product_1_name'); ?>
            </p>

            <div style="display:flex; align-items:center; gap:5px;">
                <div style="color:gold; font-size:14px;">
                    ★ ★ ★ ★ ☆
                </div>
                <span style="font-size:12px;">
                    <?php the_field('product_1_rating'); ?>/5
                </span>
            </div>

            <p style="font-weight:700; margin-top:auto;">
                <?php the_field('product_1_price'); ?>
            </p>

        </div>

        <div style="
            display:flex;
            flex-direction:column;
        ">

            <?php $img2 = get_field('product_2_image'); ?>
            <img src="<?php echo $img2['url']; ?>" 
                style="
                    width:100%;
                    height:45vw;
                    max-height:220px;
                    border-radius:10px;
                    background-color:#d9d9d9;
                    padding:8px;
                " />

            <p style="font-weight:600; margin-top:10px;">
                <?php the_field('product_2_name'); ?>
            </p>

            <div style="display:flex; align-items:center; gap:5px;">
                <div style="color:gold; font-size:14px;">
                    ★ ★ ★ ☆ ☆
                </div>
                <span style="font-size:12px;">
                    <?php the_field('product_2_rating'); ?>/5
                </span>
            </div>

            <p style="font-weight:700; margin-top:auto;">
                <?php the_field('product_2_price'); ?>
            </p>

        </div>

    </div>

</div>
</body>
</html>

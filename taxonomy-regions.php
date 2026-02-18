<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ภูมิภาค: <?php single_term_title(); ?> - AFR</title>
    <?php wp_head(); ?>
    <style>
        /* ดึงสไตล์หลักมาใช้ (แนะนำให้แยกเป็น style.css จะได้ไม่ต้องก๊อปวางบ่อยๆ) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9f9; }
        
        header { background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white; padding: 1rem 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: bold; text-decoration:none; color:white; }

        .region-header { background: #fff; padding: 3rem 0; text-align: center; border-bottom: 1px solid #eee; margin-bottom: 3rem; }
        .region-header h1 { font-size: 2.5rem; color: #FF6B35; }
        .region-header p { color: #666; font-size: 1.1rem; }

        .countries-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
        
        .country-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); transition: 0.3s; }
        .country-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
        .country-image { width: 100%; height: 200px; object-fit: cover; }
        .country-info { padding: 1.5rem; }
        .country-name { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: #333; }
        
        .btn-back { display: inline-block; margin-bottom: 20px; color: #FF6B35; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <a href="<?php echo home_url(); ?>" class="logo">🍽️ AFR</a>
            <nav>
                <ul><li><a href="<?php echo home_url(); ?>" style="color:white; text-decoration:none;">กลับหน้าหลัก</a></li></ul>
            </nav>
        </div>
    </header>

    <div class="region-header">
        <div class="container">
            <a href="<?php echo home_url(); ?>" class="btn-back">← กลับหน้าแรก</a>
            <p>ภูมิภาคเอเชีย</p>
            <h1><?php single_term_title(); ?></h1>
            <p>พบอาหารทั้งหมด <?php echo $wp_query->found_posts; ?> รายการ</p>
        </div>
    </div>

    <div class="container">
        <div class="countries-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="country-card">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium', ['class' => 'country-image']); ?>
                        <?php endif; ?>
                    </a>
                    <div class="country-info">
                        <div class="country-name"><?php the_title(); ?></div>
                        <div class="dish-description"><?php echo wp_trim_words(get_the_content(), 15); ?></div>
                        <br>
                        <a href="<?php the_permalink(); ?>" style="color: #FF6B35; text-decoration: none; font-weight: bold;">ดูรายละเอียด →</a>
                    </div>
                </div>
            <?php endwhile; else : ?>
                <p>ขออภัย ยังไม่มีข้อมูลอาหารในภูมิภาคนี</p>
            <?php endif; ?>
        </div>
    </div>

    <footer style="text-align:center; padding: 4rem 0; color: #999;">
        &copy; <?php echo date('Y'); ?> Asian Food Regions
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
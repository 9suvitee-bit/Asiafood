<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php the_title(); ?> - ข้อมูลอาหารเอเชีย</title>
    <?php wp_head(); ?>
    <style>
        footer { background-color: #333; color: white; padding: 3rem 0 1rem; margin-top: 4rem; text-align: center; }
        /* ปรับการย่อหน้าของรายการจุด (Bullet points) */
.food-content ul, .ingredients-box ul {
    padding-left: 40px; /* เพิ่มตัวเลขนี้เพื่อให้ย่อหน้าเข้าไปลึกขึ้น */
    margin-bottom: 20px;
    list-style-position: outside; /* ให้จุดอยู่นอกข้อความเพื่อความเป็นระเบียบ */
}

/* ปรับระยะห่างระหว่างแต่ละข้อ */
.food-content li, .ingredients-box li {
    margin-bottom: 10px; 
    padding-left: 5px;
}

/* สำหรับรายการย่อย (จุดซ้อนจุด ตามในรูปของคุณ) */
.food-content ul ul, .ingredients-box ul ul {
    padding-left: 30px; /* ย่อหน้าซ้อนเข้าไปอีก */
    margin-top: 5px;
    list-style-type: circle; /* เปลี่ยนสัญลักษณ์จุดย่อยเป็นวงกลมโปร่ง */
}
        /* --- 1. ดึงสไตล์หลักจากหน้าแรกมาทั้งหมด --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; }

        /* Header สไตล์หน้าแรก */
        header {
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: bold; }
        nav ul { list-style: none; display: flex; gap: 2rem; }
        nav a { color: white; text-decoration: none; transition: opacity 0.3s; }
        nav a:hover { opacity: 0.8; }

        /* แถบค้นหา สไตล์เดียวกับ Hero หน้าแรกแต่ย่อขนาด */
        .search-bar-section {
            background: linear-gradient(rgba(255, 107, 53, 0.9), rgba(247, 147, 30, 0.9));
            padding: 2rem 0;
            text-align: center;
            margin-bottom: 2rem;
        }
        .search-bar-section input {
            padding: 10px 15px;
            width: 300px;
            border: none;
            border-radius: 5px 0 0 5px;
            outline: none;
        }
        .search-bar-section button {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-weight: bold;
        }

        /* --- 2. สไตล์ส่วนเนื้อหาอาหาร --- */
        .food-detail-card {
            background: white;
            max-width: 900px;
            margin: 0 auto 3rem;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* รูปภาพสี่เหลี่ยมผืนผ้าธรรมดา (16:9) */
        .food-image-wrapper img {
            width: 100%;
            height: auto;
            aspect-ratio: 16 / 9; /* บังคับสี่เหลี่ยมผืนผ้าแนวนอน */
            object-fit: cover;
            border-radius: 5px;
            display: block;
        }

        .food-title {
            font-size: 2.5rem;
            color: #FF6B35;
            margin: 20px 0 10px;
            font-weight: bold;
        }

        .country-info {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 20px;
            display: inline-block;
            background: #fff5f0;
            padding: 5px 15px;
            border-radius: 50px;
            border: 1px solid #FF6B35;
        }

        .food-content {
            margin-top: 20px;
            font-size: 1.1rem;
            color: #444;
            line-height: 1.8;
        }

        .ingredients-box {
            margin-top: 30px;
            padding: 20px;
            background: #fafafa;
            border-left: 5px solid #FF6B35;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #FF6B35;
            text-decoration: none;
            font-weight: bold;
        }
        .back-link:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .search-bar-section input { width: 60%; }
            .food-title { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <!-- Header (สไตล์หน้าแรก) -->
    <header>
        <div class="container">
            <div class="logo">🍽️ Asian Food Regions</div>
            <nav>
                <ul>
                    <li><a href="<?php echo home_url(); ?>">หน้าแรก</a></li>
                    <li><a href="<?php echo home_url(); ?>#regions">ภูมิภาค</a></li>
                    
                </ul>
            </nav>
        </div>
    </header>

    <!-- ส่วนค้นหา (ย่อสไตล์มาจากหน้าแรก) -->
    <section class="search-bar-section">
        <div class="container">
            <form role="search" method="get" action="<?php echo home_url('/'); ?>">
                <input type="search" name="s" placeholder="ค้นหาประเทศหรืออาหาร..." value="<?php echo get_search_query(); ?>">
                <button type="submit">ค้นหา</button>
            </form>
        </div>
    </section>

    <!-- ส่วนเนื้อหาอาหาร -->
    <div class="container">
        <article class="food-detail-card">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                
                <!-- รูปภาพสี่เหลี่ยมผืนผ้า -->
                <div class="food-image-wrapper">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php endif; ?>
                </div>

                <h1 class="food-title"><?php the_title(); ?></h1>

                <!-- ชื่อประเทศ -->
                <div class="country-info">
                    🌏 <strong>ประเทศ:</strong> 
                    <?php 
                        $countries = get_the_terms(get_the_ID(), 'countries');
                        echo ($countries && !is_wp_error($countries)) ? $countries[0]->name : "ไม่ระบุ"; 
                    ?>
                </div>

                <div class="food-content">
                    <h3></h3>
                    <?php the_content(); ?>
                </div>

                <!-- ส่วนประกอบอาหาร (ดึงจาก ACF) -->
                <?php if( get_field('ingredients') ): ?>
                <div class="ingredients-box">
                    <h3></h3>
                    <p><?php the_field('ingredients'); ?></p>
                </div>
                <?php endif; ?>

                <a href="<?php echo home_url(); ?>" class="back-link">← กลับไปหน้าสำรวจภูมิภาค</a>

            <?php endwhile; endif; ?>
        </article>
    </div>

    <footer>
        <div class="footer-section">
                    
    </footer>
    <?php wp_footer(); ?>
</body>
</html>
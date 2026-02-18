<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <style>
        /* --- ยก CSS เดิมของคุณมาทั้งหมด เพื่อให้หน้าตาเหมือนเดิม --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        
        header { background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white; padding: 1rem 0; position: sticky; top: 0; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); z-index: 1000; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.8rem; font-weight: bold; }
        nav ul { list-style: none; display: flex; gap: 2rem; }
        nav a { color: white; text-decoration: none; transition: opacity 0.3s; }

        .hero { background: linear-gradient(rgba(255, 107, 53, 0.8), rgba(247, 147, 30, 0.8)), url('https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=1200&h=600&fit=crop') center/cover; color: white; padding: 8rem 0; text-align: center; }
        .hero h1 { font-size: 3.5rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); }
        .hero input[type="search"] { padding: 12px 20px; width: 300px; border-radius: 5px; border: none; font-size: 1rem; }
        .hero button { padding: 12px 25px; background: white; color: #FF6B35; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-left: 10px; }

        .tabs-container { display: flex; gap: 0; overflow-x: auto; border-bottom: 2px solid #FF6B35; margin: 3rem 0; }
        .tab-btn { padding: 1rem 1.5rem; background: none; border: none; cursor: pointer; font-size: 1rem; color: #666; border-bottom: 3px solid transparent; transition: all 0.3s; white-space: nowrap; font-weight: 500; }
        .tab-btn.active { color: #FF6B35; border-bottom-color: #FF6B35; }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .region-section h2 { text-align: center; font-size: 2rem; margin-bottom: 2rem; color: #FF6B35; }
        .countries-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; padding: 0 20px; }
        
        .country-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); transition: transform 0.3s; }
        .country-card:hover { transform: translateY(-5px); }
        .country-flag { font-size: 1.2rem; font-weight: bold; color: #FF6B35; text-align: center; padding: 1rem 0.5rem; background: linear-gradient(135deg, #fff5f0 0%, #ffe8dc 100%); }
        .country-image { width: 100%; height: 200px; border-bottom: 2px solid #FFD4B0; }
        .country-image img { width: 100%; height: 100%; object-fit: cover; }
        .country-info { padding: 1.5rem; }
        .country-name { font-size: 1.3rem; font-weight: bold; color: #333; margin-bottom: 0.5rem; }
        .dish-description { color: #666; font-size: 0.9rem; }

        footer { background-color: #333; color: white; padding: 3rem 0 1rem; margin-top: 4rem; text-align: center; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <div class="logo">🍽️ AFR</div>
            <nav>
                <ul>
                    <li><a href="<?php echo home_url(); ?>">หน้าแรก</a></li>
                    <li><a href="#regions">ภูมิภาค</a></li>
                    
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Asian Food Regions</h1>
            <p>ค้นหาอาหารประจำชาติจาก 50 ประเทศในทวีปเอเชีย</p>
            <form role="search" method="get" action="<?php echo home_url('/'); ?>">
                <input type="search" name="s" placeholder="ค้นหาชื่ออาหารหรือประเทศ..." value="<?php echo get_search_query(); ?>">
                <button type="submit">ค้นหา</button>
            </form>
        </div>
    </section>

    <section class="popular" id="regions">
        <div class="container">
            <!-- ปุ่ม Tab สำหรับกดสลับ -->
            <div class="tabs-container">
                <button class="tab-btn active" onclick="openTab(event, 'southeast')">🏯 เอเชียตะวันออกเฉียงใต้</button>
                <button class="tab-btn" onclick="openTab(event, 'east')">🏯 เอเชียตะวันออก</button>
                <button class="tab-btn" onclick="openTab(event, 'south')">🏯 เอเชียใต้</button>
                <button class="tab-btn" onclick="openTab(event, 'west')">🏯 เอเชียตะวันตกเฉียงใต้</button>
                <button class="tab-btn" onclick="openTab(event, 'central')">🏯 เอเชียกลาง</button>
            </div>

            <?php
            // ฟังก์ชันดึงข้อมูลอาหารให้ตรงตามภูมิภาค (เพื่อประหยัดโค้ด)
            function display_food_by_region($slug) {
                $query = new WP_Query(array(
                    'post_type' => 'asia-food',
                    'posts_per_page' => -1,
                    'tax_query' => array(array('taxonomy' => 'regions', 'field' => 'slug', 'terms' => $slug))
                ));

                if ($query->have_posts()) : 
                    while ($query->have_posts()) : $query->the_post(); ?>
                        <div class="country-card">
                            <div class="country-flag">
                                <?php $countries = get_the_terms(get_the_ID(), 'countries'); 
                                      echo ($countries) ? $countries[0]->name : "ไม่ระบุประเทศ"; ?>
                            </div>
                            <div class="country-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php if (has_post_thumbnail()) the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                            <div class="country-info">
                                <div class="country-name"><?php the_title(); ?></div>
                                <div class="dish-description"><?php echo wp_trim_words(get_the_content(), 20); ?></div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); 
                else : echo "<p>ยังไม่มีข้อมูลในภูมิภาคนี้</p>"; endif;
            }
            ?>

            <!-- ส่วนการแสดงผลแต่ละภูมิภาค (ID ต้องตรงกับปุ่มกด) -->
            <div id="southeast" class="tab-content active">
                <div class="region-section">
                    <h2>เอเชียตะวันออกเฉียงใต้ (Southeast Asia)</h2>
                    <div class="countries-grid"><?php display_food_by_region('southeast-asia'); ?></div>
                </div>
            </div>

            <div id="east" class="tab-content">
                <div class="region-section">
                    <h2>เอเชียตะวันออก (East Asia)</h2>
                    <div class="countries-grid"><?php display_food_by_region('east-asia'); ?></div>
                </div>
            </div>

            <div id="south" class="tab-content">
                <div class="region-section">
                    <h2>เอเชียใต้ (South Asia)</h2>
                    <div class="countries-grid"><?php display_food_by_region('south-asia'); ?></div>
                </div>
            </div>

            <div id="west" class="tab-content">
                <div class="region-section">
                    <h2>เอเชียตะวันตกเฉียงใต้ (Southwest Asia)</h2>
                    <div class="countries-grid"><?php display_food_by_region('southwest-asia'); ?></div>
                </div>
            </div>

            <div id="central" class="tab-content">
                <div class="region-section">
                    <h2>เอเชียกลาง (Central Asia)</h2>
                    <div class="countries-grid"><?php display_food_by_region('central-asia'); ?></div>
                </div>
            </div>

        </div>
    </section>

    <footer>
        <div class="footer-section">
                    
    </footer>

    <?php wp_footer(); ?>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].className = tabcontent[i].className.replace(" active", "");
            }
            tablinks = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).className += " active";
            evt.currentTarget.className += " active";
        }
    </script>
</body>
</html>
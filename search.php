<?php get_header(); ?>
<div class="container" style="padding: 50px 20px;">
    <h2>ผลการค้นหาสำหรับ: "<?php echo get_search_query(); ?>"</h2>
    <hr>
    <div class="countries-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px;">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="country-card" style="border: 1px solid #ddd; padding: 10px; border-radius: 10px;">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('medium', array('style' => 'width:100%; height:150px; object-fit:cover;')); ?>
                </a>
                <h3><?php the_title(); ?></h3>
                <a href="<?php the_permalink(); ?>">อ่านเพิ่มเติม...</a>
            </div>
        <?php endwhile; else : ?>
            <p>ขออภัย ไม่พบข้อมูลที่ท่านค้นหา</p>
        <?php endif; ?>
    </div>
    <br>
    <a href="<?php echo home_url(); ?>">กลับหน้าหลัก</a>
</div>
<?php wp_footer(); ?>
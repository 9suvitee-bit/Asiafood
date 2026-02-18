<?php
/**
 * 1. เปิดใช้งานรูปหน้าปก
 */
add_action('after_setup_theme', function() {
    add_theme_support('post-thumbnails');
});

/**
 * 2. ปรับปรุงการค้นหาให้เจอทั้งชื่ออาหารและชื่อประเทศ (ฉบับเสถียร)
 */
function afr_smart_search_logic( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        // ให้ค้นหาเฉพาะใน Post Type อาหารเอเชียเท่านั้น
        $query->set( 'post_type', 'asia-food' );
        
        // เพิ่มการค้นหาใน Taxonomy (ประเทศ และ ภูมิภาค) 
        // โดยใช้การ JOIN ตารางผ่าน Filter แทนการใช้ tax_query ปกติ เพื่อไม่ให้ชื่อโพสต์หาย
        add_filter( 'posts_where', 'afr_search_where' );
    }
}
add_action( 'pre_get_posts', 'afr_smart_search_logic' );

function afr_search_where( $where ) {
    global $wpdb;
    if ( is_search() ) {
        $user_search = get_search_query();
        $user_search = $wpdb->esc_like( $user_search );
        
        // ขยายคำสั่ง SQL ให้หาในชื่อหมวดหมู่ (Taxonomy) ด้วย
        $where .= " OR EXISTS (
            SELECT * FROM {$wpdb->term_relationships} tr 
            JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id 
            JOIN {$wpdb->terms} t ON tt.term_id = t.term_id 
            WHERE tr.object_id = {$wpdb->posts}.ID 
            AND t.name LIKE '%$user_search%'
        )";
    }
    return $where;
}

/**
 * 3. ระบบเช็คผลลัพธ์: ถ้าเจอ 1 อัน "เด้งทันที"
 */
add_action('template_redirect', 'afr_check_and_redirect');
function afr_check_and_redirect() {
    if ( is_search() && !is_admin() ) {
        global $wp_query;

        // ถ้าผลการค้นหาเจอ 1 รายการพอดี
        if ( $wp_query->post_count === 1 ) {
            $target_url = get_permalink( $wp_query->posts['0']->ID );
            wp_redirect( $target_url );
            exit;
        }
    }
}

// ปิด Admin Bar เพื่อความสวยงาม (เลือกได้ว่าจะใช้ไหม)
add_filter('show_admin_bar', '__return_false');
/**
 * Redirect search results to region archive if the search term matches a region name
 */
function afr_redirect_search_to_region() {
    if ( is_search() && !empty($_GET['s']) ) {
        $search_term = sanitize_text_field($_GET['s']);
        
        // ค้นหาว่าคำค้นหาตรงกับ slug หรือชื่อใน taxonomy 'regions' ไหม
        $term = get_term_by('name', $search_term, 'regions');
        
        // ถ้าไม่เจอด้วยชื่อ ลองหาด้วย slug (เผื่อพิมพ์ภาษาอังกฤษ)
        if (!$term) {
            $term = get_term_by('slug', $search_term, 'regions');
        }

        // ถ้าเจอภูมิภาคที่ตรงกัน ให้เด้งไปหน้านั้นเลย
        if ($term) {
            wp_redirect(get_term_link($term));
            exit;
        }
    }
}
add_action('template_redirect', 'afr_redirect_search_to_region');

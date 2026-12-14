<?php
/**
 * Plugin Name: Agenda Kegiatan Kecamatan
 * Description: CRUD Agenda Kegiatan + Kepengurusan + Hero Banner + Struktur Organisasi + Layanan + Informasi + Tautan Terkait + Berita Kebonagung + Profil Kecamatan + Testimoni + Profil Camat + PPID Pembantu + Widget Beranda + Widget Aksesibilitas + Mode Terang/Gelap untuk landing page. Tema warna hijau di seluruh fitur. Shortcode: [agenda_kegiatan], [agenda_galeri], [kepengurusan], [hero_banner], [struktur_organisasi], [layanan_kategori], [layanan_list], [informasi_kategori], [informasi_list], [tautan_terkait], [berita_kebonagung], [berita_list], [galeri_teaser], [profil_menu], [visi_misi], [selayang_pandang], [testimoni_list], [testimoni_form], [profil_camat], [ppid_pembantu], [welcome_slider], [pengunjung_counter], [cuaca_demak], [peta_demak], [jam_digital], [widget_beranda], [mode_toggle], [pencarian_website].
 * Version: 5.2
 * Author: Andrea
 */

if (!defined('ABSPATH')) { exit; } // keamanan dasar, cegah akses file langsung

/* =========================================================================
   0. PERBAIKAN GLOBAL: cegah WordPress membungkus shortcode yang berdiri
   sendiri di satu baris dengan tag <p> sebelum diproses. Tanpa ini,
   HTML/CSS yang dihasilkan shortcode (Agenda, Layanan, Testimoni, dst)
   bisa jadi berantakan/melebar karena ke-nest di dalam <p> yang tidak
   valid secara HTML. Ini perbaikan standar WordPress, aman diterapkan.
   ========================================================================= */
function agenda_plugin_fix_shortcode_autop() {
    remove_filter('the_content', 'wpautop');
    add_filter('the_content', 'wpautop', 10);
    add_filter('the_content', 'shortcode_unautop', 10);
}
add_action('init', 'agenda_plugin_fix_shortcode_autop', 20);

function agenda_design_system_css() {
    if (is_admin()) return;
    ?>
    <style id="agenda-design-system">
      :root {
        --agenda-green-950:#082b20;
        --agenda-green-900:#0d3b2b;
        --agenda-green-700:#14734d;
        --agenda-green-500:#27b77a;
        --agenda-mint:#e9f8f1;
        --agenda-ink:#10251d;
        --agenda-shadow:0 14px 34px rgba(8,43,32,.10),0 3px 10px rgba(8,43,32,.06);
        --agenda-shadow-hover:0 22px 48px rgba(8,43,32,.18),0 8px 18px rgba(8,43,32,.10);
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) {
        box-sizing:border-box;
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is(h1,h2,h3,.agenda-title,.agenda-galeri-title,.struktur-title,.tt-title,.bk-title,.tm-title,.vm-title) {
        color:var(--agenda-green-950);
        text-wrap:balance;
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is([class*="-card"],[class*="-box"],[class*="-cat"]) {
        border-radius:16px;
        box-shadow:var(--agenda-shadow);
        transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease,background-color .28s ease;
        transform-style:preserve-3d;
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is([class*="-card"],[class*="-box"],[class*="-cat"]):hover {
        transform:perspective(900px) translate3d(0,-5px,10px) rotateX(1deg);
        box-shadow:var(--agenda-shadow-hover);
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is(a,button,.agenda-btn,.tf-submit,.tt-group-bar,.lk-header,.ld-hotline,.cd-card,.jd-card) {
        transition:transform .22s ease,box-shadow .22s ease,filter .22s ease;
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is(button,.agenda-btn,.tf-submit):hover {
        transform:translateY(-2px);
        filter:brightness(1.06);
        box-shadow:0 10px 22px rgba(8,43,32,.18);
      }
      :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is(a,button):focus-visible {
        outline:3px solid var(--agenda-green-500);
        outline-offset:3px;
      }
      .agenda-search-panel { position:relative; isolation:isolate; max-width:1100px; width:calc(100% - 40px); margin:32px auto; padding:clamp(24px,5vw,48px); overflow:hidden; box-sizing:border-box; border:1px solid rgba(255,255,255,.5); border-radius:24px; color:#fff; background:radial-gradient(circle at 88% 10%,rgba(91,230,164,.38),transparent 32%),linear-gradient(135deg,#082b20,#0d573b 62%,#14734d); box-shadow:0 24px 60px rgba(8,43,32,.22),inset 0 1px rgba(255,255,255,.26); }
      .agenda-search-panel::after { content:""; position:absolute; z-index:-1; width:260px; height:260px; right:-92px; bottom:-155px; border:1px solid rgba(255,255,255,.2); border-radius:50%; box-shadow:0 0 0 24px rgba(255,255,255,.035),0 0 0 50px rgba(255,255,255,.025); }
      .agenda-search-copy { max-width:740px; margin-bottom:24px; }
      .agenda-search-eyebrow { display:inline-block; margin-bottom:10px; color:#b6f5d5; font:700 11px/1.4 Arial,sans-serif; letter-spacing:.18em; }
      .agenda-search-copy h2 { margin:0 0 9px; color:#fff; font:800 clamp(23px,3.2vw,36px)/1.2 Arial,sans-serif; letter-spacing:-.025em; }
      .agenda-search-copy p { margin:0; color:rgba(239,255,246,.82); font:400 15px/1.6 Arial,sans-serif; }
      .agenda-search-form { display:flex; align-items:center; gap:12px; width:100%; max-width:780px; padding:8px 9px 8px 16px; border:1px solid rgba(255,255,255,.62); border-radius:15px; background:#fff; box-shadow:0 12px 30px rgba(0,0,0,.16); box-sizing:border-box; }
      .agenda-search-icon { flex:0 0 22px; color:#14734d; }
      .agenda-search-form input[type=search] { flex:1 1 auto; min-width:0; width:auto; height:48px; margin:0; padding:0 6px; border:0; outline:0; box-shadow:none; color:#10251d; background:transparent; font:500 15px/1.4 Arial,sans-serif; }
      .agenda-search-form input[type=search]:focus { outline:0; box-shadow:none; }
      .agenda-search-form button { flex:0 0 auto; min-height:46px; padding:0 24px; border:0; border-radius:10px; color:#fff; background:linear-gradient(135deg,#0d573b,#27b77a); box-shadow:0 7px 16px rgba(13,87,59,.24); font:700 14px/1 Arial,sans-serif; cursor:pointer; }
      .agenda-search-form button:hover { transform:translateY(-2px); box-shadow:0 12px 22px rgba(13,87,59,.3); }
      @media(max-width:600px) { .agenda-search-panel { width:calc(100% - 28px); margin:22px auto; padding:24px 20px; border-radius:18px; } .agenda-search-form { gap:8px; padding-left:12px; } .agenda-search-form button { padding:0 16px; } .agenda-search-form input[type=search] { font-size:14px; } }
      :is(.agenda-galeri-wrap,.struktur-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.tm-wrap,.desa-wrap) :is(img,.struktur-card) {
        transition:transform .45s ease,filter .35s ease;
      }
      :is(.agenda-galeri-wrap,.struktur-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.tm-wrap,.desa-wrap) a:hover img,
      .agenda-galeri-wrap .agenda-album-card:hover img {
        transform:scale(1.035);
        filter:saturate(1.08);
      }
      .agenda-wrap .agenda-banner-label,
      .agenda-wrap .agenda-btn-filter,
      .tf-wrap .tf-submit,
      .cd-card,
      .jd-card,
      .wb-wrap .pc-icon {
        background-image:linear-gradient(135deg,var(--agenda-green-900),var(--agenda-green-700) 58%,var(--agenda-green-500));
      }
      .agenda-wrap .agenda-banner,
      .agenda-wrap table.agenda-table,
      .agenda-galeri-wrap .agenda-album-card,
      .tt-wrap .tt-card,
      .tf-wrap,
      .vm-wrap .vm-visi-box {
        border-color:rgba(20,115,77,.16);
      }
      .agenda-wrap .agenda-table-scroll,
      .agenda-wrap .agenda-banner-value,
      .agenda-galeri-wrap,
      .tm-wrap .tm-scroll-outer {
        perspective:1200px;
      }
      @media (hover:none) {
        :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is([class*="-card"],[class*="-box"],[class*="-cat"]):hover,
        :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) :is(button,.agenda-btn,.tf-submit):hover {
          transform:none;
          filter:none;
        }
      }
      @media (prefers-reduced-motion:reduce) {
        :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) *,
        :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) *::before,
        :is(.agenda-wrap,.agenda-galeri-wrap,.kepengurusan-wrap,.struktur-wrap,.layanan-wrap,.info-wrap,.tt-wrap,.bk-wrap,.gt-wrap,.pf-wrap,.vm-wrap,.sp-wrap,.tm-wrap,.tf-wrap,.cm-wrap,.ppid-wrap,.ws-wrap,.wb-wrap,.desa-wrap) *::after {
          scroll-behavior:auto !important;
          transition-duration:.01ms !important;
          animation-duration:.01ms !important;
          animation-iteration-count:1 !important;
        }
      }
    </style>
    <?php
}
add_action('wp_head', 'agenda_design_system_css', 99);

function agenda_site_search_shortcode() {
    $search_id = wp_unique_id('agenda-site-search-');
    ob_start();
    ?>
    <section class="agenda-search-panel" aria-label="Pencarian website">
        <div class="agenda-search-copy">
            <span class="agenda-search-eyebrow">JELAJAHI WEBSITE</span>
            <h2>Informasi yang Anda butuhkan, lebih mudah ditemukan.</h2>
            <p>Cari berita, halaman, dan informasi publik Kecamatan Kebonagung.</p>
        </div>
        <form class="agenda-search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="<?php echo esc_attr($search_id); ?>">Cari di website</label>
            <svg class="agenda-search-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="2"></circle><path d="m16 16 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path></svg>
            <input id="<?php echo esc_attr($search_id); ?>" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Cari berita, layanan, atau informasi..." required>
            <input type="hidden" name="post_type" value="any">
            <button type="submit">Cari</button>
        </form>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('pencarian_website', 'agenda_site_search_shortcode');

function agenda_add_home_search($content) {
    if (is_admin() || !is_front_page() || !is_main_query() || !in_the_loop() || has_shortcode($content, 'pencarian_website')) {
        return $content;
    }

    return agenda_site_search_shortcode() . $content;
}
add_filter('the_content', 'agenda_add_home_search', 12);

function agenda_expand_public_search_post_types($query) {
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return;
    }

    $post_types = get_post_types(array(
        'public'             => true,
        'exclude_from_search'=> false,
    ), 'names');
    $query->set('post_type', array_values(array_unique(array_merge(array('post', 'page'), $post_types))));
}
add_action('pre_get_posts', 'agenda_expand_public_search_post_types');

function agenda_render_page_loader() {
    if (is_admin()) return;

    $logo_id = get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'thumbnail') : '';
    if (!$logo_url) $logo_url = get_site_icon_url(96);
    ?>
    <style id="agenda-page-loader-styles">
      .agenda-page-loader { position:fixed; inset:0; z-index:1000000; display:flex; align-items:center; justify-content:center; padding:24px; background:radial-gradient(ellipse at 50% 35%,#175c40 0%,#0b3527 48%,#061c16 100%); color:#fff; opacity:1; visibility:visible; transition:opacity .35s ease,visibility .35s ease; }
      .agenda-page-loader.is-hidden { opacity:0; visibility:hidden; pointer-events:none; }
      .agenda-loader-content { display:flex; flex-direction:column; align-items:center; text-align:center; }
      .agenda-loader-mark { position:relative; display:grid; place-items:center; width:112px; height:112px; margin-bottom:24px; border:1px solid rgba(255,255,255,.35); border-radius:32px; background:linear-gradient(145deg,rgba(255,255,255,.22),rgba(255,255,255,.06)); box-shadow:0 22px 60px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.3); backdrop-filter:blur(14px); transform:perspective(500px) rotateY(-8deg) rotateX(5deg); }
      .agenda-loader-mark::before { content:""; position:absolute; inset:-8px; border:2px solid transparent; border-top-color:#8af0be; border-right-color:rgba(138,240,190,.4); border-radius:38px; animation:agenda-loader-spin 1.8s linear infinite; }
      .agenda-loader-mark img { position:relative; z-index:1; width:72px; height:72px; object-fit:contain; border-radius:16px; }
      .agenda-loader-monogram { font:800 36px/1 Arial,sans-serif; letter-spacing:-3px; color:#fff; text-shadow:0 4px 16px rgba(0,0,0,.25); }
      .agenda-loader-title { margin:0; font:800 clamp(19px,4vw,25px)/1.25 Arial,sans-serif; letter-spacing:.12em; }
      .agenda-loader-slogan { margin:9px 0 22px; color:#c9f5df; font:500 14px/1.5 Arial,sans-serif; letter-spacing:.05em; }
      .agenda-loader-track { width:160px; height:3px; overflow:hidden; border-radius:5px; background:rgba(255,255,255,.18); }
      .agenda-loader-track::after { content:""; display:block; width:44%; height:100%; border-radius:5px; background:#8af0be; box-shadow:0 0 14px rgba(138,240,190,.75); animation:agenda-loader-progress 1.25s ease-in-out infinite; }
      @keyframes agenda-loader-spin { to { transform:rotate(360deg); } }
      @keyframes agenda-loader-progress { 0% { transform:translateX(-110%); } 100% { transform:translateX(360%); } }
      @media (prefers-reduced-motion:reduce) { .agenda-page-loader,.agenda-loader-mark,.agenda-loader-mark::before,.agenda-loader-track::after { animation:none !important; transition:none !important; } }
    </style>
    <div class="agenda-page-loader" id="agenda-page-loader" role="status" aria-live="polite" aria-label="Memuat halaman">
        <div class="agenda-loader-content">
            <div class="agenda-loader-mark">
                <?php if ($logo_url): ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="">
                <?php else: ?>
                    <span class="agenda-loader-monogram" aria-hidden="true">D</span>
                <?php endif; ?>
            </div>
            <p class="agenda-loader-title">KECAMATAN KEBONAGUNG</p>
            <p class="agenda-loader-slogan">Melayani dengan CINTA</p>
            <div class="agenda-loader-track" aria-hidden="true"></div>
        </div>
    </div>
    <script id="agenda-page-loader-script">
    (function(){
        var loader = document.getElementById('agenda-page-loader');
        if (!loader) return;
        var hideTimer;
        function hideLoader(){
            window.clearTimeout(hideTimer);
            loader.classList.add('is-hidden');
            window.setTimeout(function(){ if (loader.parentNode) loader.parentNode.removeChild(loader); }, 450);
        }
        function showLoader(){
            loader.classList.remove('is-hidden');
            window.clearTimeout(hideTimer);
            hideTimer = window.setTimeout(hideLoader, 12000);
        }
        window.addEventListener('load', function(){ hideTimer = window.setTimeout(hideLoader, 350); }, {once:true});
        window.addEventListener('pageshow', hideLoader);
        document.addEventListener('click', function(event){
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            var link = event.target.closest ? event.target.closest('a[href]') : null;
            if (!link || link.target || link.hasAttribute('download')) return;
            var destination;
            try { destination = new URL(link.href, window.location.href); } catch (error) { return; }
            if (destination.origin !== window.location.origin || destination.href === window.location.href) return;
            if (/^(mailto:|tel:|javascript:)/i.test(link.getAttribute('href') || '')) return;
            showLoader();
        });
        document.addEventListener('submit', function(event){
            var form = event.target;
            if (!form || form.target || form.method.toLowerCase() === 'dialog') return;
            var action;
            try { action = new URL(form.action || window.location.href, window.location.href); } catch (error) { return; }
            if (action.origin === window.location.origin) showLoader();
        });
    })();
    </script>
    <?php
}
add_action('wp_footer', 'agenda_render_page_loader', 99);


/* =========================================================================
   1. CUSTOM POST TYPE "Agenda Kegiatan"
   Ini yang bikin admin punya menu sendiri di sidebar wp-admin untuk
   Tambah / Edit / Hapus agenda, persis seperti menu Posts biasa.
   ========================================================================= */
function agenda_register_cpt() {
    register_post_type('agenda_kegiatan', array(
        'labels' => array(
            'name'               => 'Agenda Kegiatan',
            'singular_name'      => 'Agenda',
            'add_new'            => 'Tambah Agenda',
            'add_new_item'       => 'Tambah Agenda Baru',
            'edit_item'          => 'Edit Agenda',
            'new_item'           => 'Agenda Baru',
            'view_item'          => 'Lihat Agenda',
            'all_items'          => 'Semua Agenda',
            'search_items'       => 'Cari Agenda',
            'not_found'          => 'Belum ada agenda.',
            'not_found_in_trash' => 'Tidak ada agenda di sampah.',
        ),
        'public'              => false,   // tidak punya halaman sendiri, tampil lewat shortcode
        'show_ui'             => true,    // tapi tetap muncul di menu wp-admin
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-calendar-alt',
        'menu_position'       => 20,
        'supports'            => array('title'),   // Judul = nama acara
        'show_in_rest'        => false,   // WAJIB false: pakai editor klasik, hindari isu save lewat REST API
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'agenda_register_cpt');

/* =========================================================================
   2. TAXONOMY "Pegawai"
   Supaya admin bisa nambah/pilih nama pegawai sendiri kapan saja,
   tanpa perlu edit kode. Berfungsi seperti kategori/tag.
   ========================================================================= */
function agenda_register_taxonomy() {
    register_taxonomy('agenda_pegawai', 'agenda_kegiatan', array(
        'label'             => 'Pegawai',
        'labels'            => array(
            'name'              => 'Pegawai',
            'singular_name'     => 'Pegawai',
            'menu_name'         => 'Pegawai',
            'all_items'         => 'Semua Pegawai',
            'edit_item'         => 'Edit Pegawai',
            'update_item'       => 'Simpan Pegawai',
            'add_new_item'      => 'Tambah Pegawai Baru',
            'new_item_name'     => 'Nama Pegawai Baru',
            'search_items'      => 'Cari Pegawai',
            'not_found'         => 'Pegawai tidak ditemukan.',
        ),
        'hierarchical'      => true,
        'meta_box_cb'       => 'post_categories_meta_box',
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => false,
        'query_var'         => true,
    ));
}
add_action('init', 'agenda_register_taxonomy');

/* =========================================================================
   3. META BOX: Tanggal, Jam, Tempat
   Ini kotak input tambahan yang muncul di layar Tambah/Edit Agenda.
   ========================================================================= */
function agenda_add_meta_box() {
    add_meta_box(
        'agenda_detail',
        'Detail Agenda (Tanggal, Jam, Tempat)',
        'agenda_meta_box_html',
        'agenda_kegiatan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'agenda_add_meta_box');

function agenda_meta_box_html($post) {
    wp_nonce_field('agenda_save_meta', 'agenda_meta_nonce');
    $tanggal    = get_post_meta($post->ID, '_agenda_tanggal', true);
    $jam        = get_post_meta($post->ID, '_agenda_jam', true);
    $tempat     = get_post_meta($post->ID, '_agenda_tempat', true);
    $keterangan = get_post_meta($post->ID, '_agenda_keterangan', true);
    ?>
    <p>
        <label><strong>Tanggal Kegiatan</strong></label><br>
        <input type="date" name="agenda_tanggal" value="<?php echo esc_attr($tanggal); ?>" style="width:100%;max-width:300px;">
    </p>
    <p>
        <label><strong>Jam</strong></label><br>
        <input type="time" name="agenda_jam" value="<?php echo esc_attr($jam); ?>" style="width:100%;max-width:300px;">
    </p>
    <p>
        <label><strong>Tempat</strong></label><br>
        <input type="text" name="agenda_tempat" value="<?php echo esc_attr($tempat); ?>" style="width:100%;max-width:500px;" placeholder="Contoh: R. Ekspose Inspektorat Kab. Demak">
    </p>
    <p>
        <label><strong>Keterangan Lengkap</strong> (opsional)</label><br>
        <textarea name="agenda_keterangan" rows="5" style="width:100%;max-width:700px;" placeholder="Ceritakan kegiatan ini lebih lengkap, seperti menulis berita. Ini akan ikut muncul di feed Berita Kebonagung di halaman depan bersama foto dokumentasinya."><?php echo esc_textarea($keterangan); ?></textarea>
    </p>
    <p style="color:#777;">
        Judul acara diisi di kotak <strong>Judul</strong> di bagian paling atas halaman ini.
        Pegawai yang bersangkutan dipilih/ditambah di kotak <strong>Pegawai</strong> di sisi kanan.
        <strong>Keterangan Lengkap</strong> di atas cuma dipakai kalau agenda ini juga punya foto dokumentasi
        (jadi muncul sebagai "berita" di halaman depan) - kalau tidak diisi, tetap tampil normal di tabel agenda seperti biasa.
    </p>
    <?php
}

function agenda_save_meta($post_id) {
    if (!isset($_POST['agenda_meta_nonce']) || !wp_verify_nonce($_POST['agenda_meta_nonce'], 'agenda_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['agenda_tanggal'])) {
        update_post_meta($post_id, '_agenda_tanggal', sanitize_text_field($_POST['agenda_tanggal']));
    }
    if (isset($_POST['agenda_jam'])) {
        update_post_meta($post_id, '_agenda_jam', sanitize_text_field($_POST['agenda_jam']));
    }
    if (isset($_POST['agenda_tempat'])) {
        update_post_meta($post_id, '_agenda_tempat', sanitize_text_field($_POST['agenda_tempat']));
    }
    if (isset($_POST['agenda_keterangan'])) {
        update_post_meta($post_id, '_agenda_keterangan', sanitize_textarea_field($_POST['agenda_keterangan']));
    }
}
add_action('save_post_agenda_kegiatan', 'agenda_save_meta');

/* =========================================================================
   4. Kolom tambahan di daftar "Semua Agenda" (tabel admin) biar gampang dilihat
   ========================================================================= */
function agenda_admin_columns($columns) {
    $columns['agenda_tanggal'] = 'Tanggal';
    $columns['agenda_jam']     = 'Jam';
    $columns['agenda_tempat']  = 'Tempat';
    return $columns;
}
add_filter('manage_agenda_kegiatan_posts_columns', 'agenda_admin_columns');

function agenda_admin_column_content($column, $post_id) {
    if ($column === 'agenda_tanggal') {
        echo esc_html(get_post_meta($post_id, '_agenda_tanggal', true));
    }
    if ($column === 'agenda_jam') {
        echo esc_html(get_post_meta($post_id, '_agenda_jam', true));
    }
    if ($column === 'agenda_tempat') {
        echo esc_html(get_post_meta($post_id, '_agenda_tempat', true));
    }
}
add_action('manage_agenda_kegiatan_posts_custom_column', 'agenda_admin_column_content', 10, 2);

/* =========================================================================
   5. Helper: ubah "2026-07-20" jadi "Senin, 20 Juli 2026"
   ========================================================================= */
function agenda_format_tanggal_indo($iso_date) {
    if (empty($iso_date)) return '-';
    $bulan = array(1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
    $hari  = array('Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu');
    $ts = strtotime($iso_date);
    if (!$ts) return esc_html($iso_date);
    $nama_hari  = $hari[date('w', $ts)];
    $tgl        = date('j', $ts);
    $nama_bulan = $bulan[(int) date('n', $ts)];
    $tahun      = date('Y', $ts);
    return "$nama_hari, $tgl $nama_bulan $tahun";
}

function agenda_sort_posts_by_schedule($posts) {
    usort($posts, function($a, $b) {
        $date_a = get_post_meta($a->ID, '_agenda_tanggal', true);
        $date_b = get_post_meta($b->ID, '_agenda_tanggal', true);
        $date_order = strcmp($date_a, $date_b);
        if ($date_order !== 0) return $date_order;

        $time_a = get_post_meta($a->ID, '_agenda_jam', true);
        $time_b = get_post_meta($b->ID, '_agenda_jam', true);
        $time_order = strcmp($time_a, $time_b);
        if ($time_order !== 0) return $time_order;

        return (int) $a->ID <=> (int) $b->ID;
    });

    return $posts;
}

/* =========================================================================
   6. CSS untuk tampilan tabel di halaman depan
   ========================================================================= */
function agenda_frontend_css() {
    ?>
    <style>
      .agenda-wrap { display:block; position:static; width:calc(100% - 40px); max-width:1100px; margin:0 auto; padding:0; font-family:Arial,Helvetica,sans-serif; color:#222; box-sizing:border-box; }
      .agenda-banner { display:flex; align-items:stretch; border:1px solid #1abc9c; border-radius:3px; overflow:hidden; margin-bottom:24px; }
      .agenda-banner-label { background:#1abc9c; color:#fff; font-weight:bold; padding:10px 18px; white-space:nowrap; display:flex; align-items:center; }
      .agenda-banner-value { flex:1; padding:10px 18px; display:flex; align-items:center; }
      .agenda-mini-table { width:100%; border-collapse:collapse; font-size:13px; }
      .agenda-mini-table th { text-align:left; padding:4px 8px; border-bottom:1px solid #ddd; font-weight:700; }
      .agenda-mini-table td { padding:4px 8px; vertical-align:top; }
      .agenda-mini-table th:nth-child(2), .agenda-mini-table td:nth-child(2) { white-space:nowrap; }
      .agenda-mini-table th.center, .agenda-mini-table td.center { text-align:center; }
      .agenda-title { text-align:center; font-size:26px; font-weight:600; margin:10px 0 24px; }
      .agenda-filter-row { display:flex; flex-wrap:wrap; gap:12px; margin-bottom:18px; }
      .agenda-filter-row select, .agenda-filter-row input[type="date"] { padding:8px 12px; border:1px solid #ccc; border-radius:3px; font-size:14px; min-width:180px; }
      .agenda-btn { padding:8px 20px; border:none; border-radius:3px; font-size:14px; font-weight:600; color:#fff; cursor:pointer; }
      .agenda-btn-filter { background:#2f9e64; }
      .agenda-btn-filter:hover { background:#24824e; }
      .agenda-btn-reset { background:#e67e22; }
      .agenda-btn-reset:hover { background:#cf6c15; }
      .agenda-table-scroll { width:100%; overflow-x:auto; }
      table.agenda-table { width:100%; min-width:900px; border-collapse:collapse; font-size:14px; table-layout:fixed; }
      table.agenda-table th { background:#fff; border-bottom:2px solid #ddd; padding:14px 10px; text-align:center; font-weight:700; }
      table.agenda-table td { border-bottom:1px solid #eee; padding:14px 10px; vertical-align:top; word-wrap:break-word; overflow-wrap:break-word; }
      table.agenda-table th:nth-child(3), table.agenda-table td:nth-child(3) { white-space:nowrap; }
      table.agenda-table td.center, table.agenda-table th.center { text-align:center; }
      table.agenda-table td.agenda-empty { text-align:center; color:#888; padding:24px 10px; }
      @media (max-width:700px) {
        .agenda-wrap { width:calc(100% - 28px); }
        .agenda-banner { flex-direction:column; }
        .agenda-banner-value { display:block; overflow-x:auto; }
        .agenda-filter-row select, .agenda-filter-row input[type="date"] { min-width:140px; flex:1; }
        table.agenda-table { table-layout:auto; }
      }
    </style>
    <?php
}

/* =========================================================================
   7. SHORTCODE [agenda_kegiatan]
   Tempel shortcode ini di halaman "Agenda Hari Ini" (ganti shortcode
   Smart Slider yang lama). Filter jalan lewat reload halaman biasa
   (form GET), jadi tidak butuh JavaScript/REST API sama sekali.
   ========================================================================= */
function agenda_shortcode_render() {
    ob_start();
    agenda_frontend_css();

    // Ambil daftar pegawai untuk dropdown filter
    $terms = get_terms(array(
        'taxonomy'   => 'agenda_pegawai',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ));

    // Cek agenda hari ini
    $today = current_time('Y-m-d');
    $today_query = new WP_Query(array(
        'post_type'      => 'agenda_kegiatan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(array('key' => '_agenda_tanggal', 'value' => $today, 'compare' => '=')),
    ));
    $today_query->posts = agenda_sort_posts_by_schedule($today_query->posts);

    // Ambil nilai filter dari URL (?agenda_pegawai_filter=...&agenda_tanggal_filter=...)
    $filter_pegawai = isset($_GET['agenda_pegawai_filter']) ? sanitize_text_field($_GET['agenda_pegawai_filter']) : '';
    $filter_tanggal = isset($_GET['agenda_tanggal_filter']) ? sanitize_text_field($_GET['agenda_tanggal_filter']) : '';

    $args = array(
        'post_type'      => 'agenda_kegiatan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => '_agenda_tanggal',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
    );
    if ($filter_pegawai) {
        $args['tax_query'] = array(array('taxonomy' => 'agenda_pegawai', 'field' => 'slug', 'terms' => $filter_pegawai));
    }
    if ($filter_tanggal) {
        $args['meta_query'] = array(array('key' => '_agenda_tanggal', 'value' => $filter_tanggal, 'compare' => '='));
    }
    $query = new WP_Query($args);
    $query->posts = agenda_sort_posts_by_schedule($query->posts);

    $current_url = strtok(esc_url_raw($_SERVER['REQUEST_URI']), '?');
    ?>
    <div class="agenda-wrap">

        <div class="agenda-banner">
            <div class="agenda-banner-label">Agenda hari ini :</div>
            <div class="agenda-banner-value">
                <?php if ($today_query->have_posts()): ?>
                    <table class="agenda-mini-table">
                        <thead>
                            <tr>
                                <th class="center" style="width:10%;">No</th>
                                <th class="center" style="width:20%;">Jam</th>
                                <th>Acara</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no_today = 1;
                            while ($today_query->have_posts()): $today_query->the_post();
                                $jam = get_post_meta(get_the_ID(), '_agenda_jam', true);
                                ?>
                                <tr>
                                    <td class="center"><?php echo $no_today++; ?></td>
                                    <td class="center"><?php echo esc_html($jam); ?></td>
                                    <td><?php echo esc_html(get_the_title()); ?></td>
                                </tr>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    Belum ada agenda
                <?php endif; ?>
            </div>
        </div>

        <div class="agenda-title">Daftar Agenda Kegiatan</div>

        <form method="get" action="<?php echo esc_url($current_url); ?>" class="agenda-filter-row">
            <select name="agenda_pegawai_filter">
                <option value="">-- Pilih Pegawai --</option>
                <?php foreach ($terms as $term): ?>
                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($filter_pegawai, $term->slug); ?>>
                        <?php echo esc_html($term->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="agenda_tanggal_filter" value="<?php echo esc_attr($filter_tanggal); ?>">
            <button type="submit" class="agenda-btn agenda-btn-filter">Filter</button>
            <?php if ($filter_pegawai || $filter_tanggal): ?>
                <a href="<?php echo esc_url($current_url); ?>" class="agenda-btn agenda-btn-reset" style="text-decoration:none;display:inline-flex;align-items:center;">Reset</a>
            <?php endif; ?>
        </form>

        <div class="agenda-table-scroll">
            <table class="agenda-table">
                <thead>
                    <tr>
                        <th class="center" style="width:5%;">No</th>
                        <th style="width:14%;">Hari / Tanggal</th>
                        <th class="center" style="width:9%;">Jam</th>
                        <th style="width:27%;">Acara</th>
                        <th style="width:17%;">Tempat</th>
                        <th style="width:16%;">Pegawai</th>
                        <th class="center" style="width:12%;">Dokumentasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query->have_posts()): $no = 1; $lightboxes = array(); ?>
                        <?php while ($query->have_posts()): $query->the_post();
                            $tanggal = get_post_meta(get_the_ID(), '_agenda_tanggal', true);
                            $jam     = get_post_meta(get_the_ID(), '_agenda_jam', true);
                            $tempat  = get_post_meta(get_the_ID(), '_agenda_tempat', true);
                            $pegawai_terms = get_the_terms(get_the_ID(), 'agenda_pegawai');
                            if ($pegawai_terms && !is_wp_error($pegawai_terms)) {
                                $pegawai_names = wp_list_pluck($pegawai_terms, 'name');
                                usort($pegawai_names, 'strcasecmp');
                                $pegawai_names = implode(', ', $pegawai_names);
                            } else {
                                $pegawai_names = '-';
                            }
                            $foto_ids = get_post_meta(get_the_ID(), '_agenda_foto_ids', true);
                            $foto_ids = is_array($foto_ids) ? $foto_ids : array();
                            if (!empty($foto_ids)) { $lightboxes[] = get_the_ID(); }
                            ?>
                            <tr>
                                <td class="center"><?php echo $no++; ?></td>
                                <td><?php echo esc_html(agenda_format_tanggal_indo($tanggal)); ?></td>
                                <td class="center"><?php echo esc_html($jam); ?></td>
                                <td><?php echo esc_html(get_the_title()); ?></td>
                                <td><?php echo esc_html($tempat); ?></td>
                                <td><?php echo esc_html($pegawai_names); ?></td>
                                <td class="center">
                                    <?php if (!empty($foto_ids)): ?>
                                        <a href="javascript:void(0)" onclick="agendaOpenAlbum(<?php echo (int) get_the_ID(); ?>)" style="color:#2f9e64;font-weight:600;text-decoration:none;">
                                            <?php echo count($foto_ids); ?> foto
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="agenda-empty">Tidak ada agenda yang cocok dengan filter.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($lightboxes)): foreach ($lightboxes as $lb_id):
            $foto_ids_lb = get_post_meta($lb_id, '_agenda_foto_ids', true);
            $foto_ids_lb = is_array($foto_ids_lb) ? $foto_ids_lb : array();
            $title_lb = get_the_title($lb_id);
            $tanggal_lb = get_post_meta($lb_id, '_agenda_tanggal', true);
            ?>
            <div class="agenda-lightbox" id="agenda-lightbox-<?php echo (int) $lb_id; ?>">
                <span class="agenda-lightbox-close" onclick="agendaCloseAlbum(<?php echo (int) $lb_id; ?>)">&times;</span>
                <div class="agenda-lightbox-track">
                    <?php foreach ($foto_ids_lb as $fid):
                        $full = wp_get_attachment_image_src($fid, 'large');
                        if ($full): ?>
                            <img src="<?php echo esc_url($full[0]); ?>" alt="">
                        <?php endif;
                    endforeach; ?>
                </div>
                <div class="agenda-lightbox-caption">
                    <?php echo esc_html($title_lb); ?> &mdash; <?php echo esc_html(agenda_format_tanggal_indo($tanggal_lb)); ?>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <?php if (!empty($lightboxes)): ?>
    <style>
      .agenda-lightbox { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.88); z-index:9999; align-items:center; justify-content:center; flex-direction:column; }
      .agenda-lightbox.active { display:flex; }
      .agenda-lightbox-close { position:absolute; top:20px; right:30px; color:#fff; font-size:32px; cursor:pointer; }
      .agenda-lightbox-track { display:flex; overflow-x:auto; gap:10px; max-width:90vw; padding:20px; }
      .agenda-lightbox-track img { max-height:75vh; border-radius:4px; }
      .agenda-lightbox-caption { color:#fff; margin-top:10px; text-align:center; max-width:80vw; }
    </style>
    <script>
      function agendaOpenAlbum(id) {
        var el = document.getElementById('agenda-lightbox-' + id);
        if (el) el.classList.add('active');
      }
      function agendaCloseAlbum(id) {
        var el = document.getElementById('agenda-lightbox-' + id);
        if (el) el.classList.remove('active');
      }
    </script>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}
add_shortcode('agenda_kegiatan', 'agenda_shortcode_render');

/* =========================================================================
   8. META BOX: Foto Dokumentasi
   Admin bisa pilih beberapa foto dari Media Library WordPress bawaan
   untuk dilampirkan ke satu agenda. Kumpulan foto ini nanti jadi
   satu "album" di galeri halaman depan.
   ========================================================================= */
function agenda_add_foto_meta_box() {
    add_meta_box(
        'agenda_foto',
        'Foto Dokumentasi',
        'agenda_foto_meta_box_html',
        'agenda_kegiatan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'agenda_add_foto_meta_box');

function agenda_foto_meta_box_html($post) {
    wp_nonce_field('agenda_save_foto', 'agenda_foto_nonce');
    $foto_ids = get_post_meta($post->ID, '_agenda_foto_ids', true);
    $foto_ids = is_array($foto_ids) ? $foto_ids : array();
    ?>
    <div id="agenda-foto-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
        <?php foreach ($foto_ids as $id):
            $thumb = wp_get_attachment_image_src($id, 'thumbnail');
            if ($thumb): ?>
                <div class="agenda-foto-item" data-id="<?php echo esc_attr($id); ?>" style="position:relative;">
                    <img src="<?php echo esc_url($thumb[0]); ?>" style="width:100px;height:100px;object-fit:cover;border:1px solid #ccc;border-radius:4px;">
                    <button type="button" class="agenda-foto-remove" style="position:absolute;top:-6px;right:-6px;background:#dc3232;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;line-height:1;">&times;</button>
                </div>
            <?php endif;
        endforeach; ?>
    </div>
    <input type="hidden" name="agenda_foto_ids" id="agenda_foto_ids" value="<?php echo esc_attr(implode(',', $foto_ids)); ?>">
    <button type="button" class="button" id="agenda-pilih-foto">Pilih / Tambah Foto</button>
    <p style="color:#777;">Bisa pilih beberapa foto sekaligus dari Media Library. Semua foto di sini akan jadi satu album untuk agenda ini di halaman Galeri.</p>
    <?php
}

function agenda_save_foto($post_id) {
    if (!isset($_POST['agenda_foto_nonce']) || !wp_verify_nonce($_POST['agenda_foto_nonce'], 'agenda_save_foto')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['agenda_foto_ids'])) {
        $raw = sanitize_text_field($_POST['agenda_foto_ids']);
        $ids = array_filter(array_map('intval', explode(',', $raw)));
        update_post_meta($post_id, '_agenda_foto_ids', array_values($ids));
    }
}
add_action('save_post_agenda_kegiatan', 'agenda_save_foto');

/* Script admin: tombol "Pilih Foto" pakai Media Library bawaan WordPress (wp.media).
   Ini HANYA jalan di layar edit Agenda, dan tidak disimpan sebagai konten halaman,
   jadi tidak akan memicu isu blokir seperti Custom HTML block sebelumnya. */
function agenda_admin_enqueue($hook) {
    global $post_type;
    if ($post_type !== 'agenda_kegiatan') return;
    if (!in_array($hook, array('post.php', 'post-new.php'), true)) return;

    wp_enqueue_media();
    wp_enqueue_script('jquery');

    $inline_js = "
    jQuery(function($){
        var frame;
        function refreshHidden(){
            var ids = [];
            $('#agenda-foto-preview .agenda-foto-item').each(function(){ ids.push($(this).data('id')); });
            $('#agenda_foto_ids').val(ids.join(','));
        }
        $('#agenda-pilih-foto').on('click', function(e){
            e.preventDefault();
            frame = wp.media({
                title: 'Pilih Foto Dokumentasi',
                multiple: true,
                library: { type: 'image' }
            });
            frame.on('select', function(){
                var selection = frame.state().get('selection');
                selection.each(function(attachment){
                    attachment = attachment.toJSON();
                    if ($('#agenda-foto-preview .agenda-foto-item[data-id=\"'+attachment.id+'\"]').length) return;
                    var thumb = (attachment.sizes && attachment.sizes.thumbnail) ? attachment.sizes.thumbnail.url : attachment.url;
                    var html = '<div class=\"agenda-foto-item\" data-id=\"'+attachment.id+'\" style=\"position:relative;\">' +
                               '<img src=\"'+thumb+'\" style=\"width:100px;height:100px;object-fit:cover;border:1px solid #ccc;border-radius:4px;\">' +
                               '<button type=\"button\" class=\"agenda-foto-remove\" style=\"position:absolute;top:-6px;right:-6px;background:#dc3232;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;line-height:1;\">&times;</button>' +
                               '</div>';
                    $('#agenda-foto-preview').append(html);
                });
                refreshHidden();
            });
            frame.open();
        });
        $(document).on('click', '.agenda-foto-remove', function(){
            $(this).closest('.agenda-foto-item').remove();
            refreshHidden();
        });
    });
    ";
    wp_add_inline_script('jquery', $inline_js);
}
add_action('admin_enqueue_scripts', 'agenda_admin_enqueue');

/* =========================================================================
   9. SHORTCODE [agenda_galeri]
   Tempel di halaman baru, misalnya "Dokumentasi Kegiatan" atau "Galeri Foto".
   Menampilkan foto dikelompokkan per album (1 agenda = 1 album).
   Hanya agenda yang punya foto yang muncul di sini.
   ========================================================================= */
function agenda_galeri_css() {
    ?>
    <style>
      .agenda-galeri-wrap { max-width:1100px; margin:0 auto; font-family:Arial,Helvetica,sans-serif; color:#222; }
      .agenda-galeri-title { text-align:center; font-size:26px; font-weight:600; margin:10px 0 24px; }
      .agenda-album-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:20px; }
      .agenda-album-card { border:1px solid #eee; border-radius:6px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.06); cursor:pointer; background:#fff; }
      .agenda-album-card img { width:100%; height:150px; object-fit:cover; display:block; }
      .agenda-album-info { padding:10px 12px; }
      .agenda-album-info h4 { margin:0 0 4px; font-size:15px; }
      .agenda-album-info span { font-size:12px; color:#777; }
      .agenda-lightbox { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.88); z-index:9999; align-items:center; justify-content:center; flex-direction:column; }
      .agenda-lightbox.active { display:flex; }
      .agenda-lightbox-close { position:absolute; top:20px; right:30px; color:#fff; font-size:32px; cursor:pointer; }
      .agenda-lightbox-track { display:flex; overflow-x:auto; gap:10px; max-width:90vw; padding:20px; }
      .agenda-lightbox-track img { max-height:75vh; border-radius:4px; }
      .agenda-lightbox-caption { color:#fff; margin-top:10px; text-align:center; max-width:80vw; }
      @media (max-width:700px) {
        .agenda-album-grid { grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); }
      }
    </style>
    <?php
}

function agenda_galeri_shortcode_render() {
    ob_start();
    agenda_galeri_css();

    $query = new WP_Query(array(
        'post_type'      => 'agenda_kegiatan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_key'       => '_agenda_tanggal',
        'orderby'        => 'meta_value',
        'order'          => 'DESC',
    ));

    $albums = array();
    if ($query->have_posts()) {
        while ($query->have_posts()) { $query->the_post();
            $foto_ids = get_post_meta(get_the_ID(), '_agenda_foto_ids', true);
            if (!empty($foto_ids) && is_array($foto_ids)) {
                $albums[] = array(
                    'id'       => get_the_ID(),
                    'title'    => get_the_title(),
                    'tanggal'  => get_post_meta(get_the_ID(), '_agenda_tanggal', true),
                    'foto_ids' => $foto_ids,
                );
            }
        }
        wp_reset_postdata();
    }
    ?>
    <div class="agenda-galeri-wrap">
        <div class="agenda-galeri-title">Dokumentasi Kegiatan</div>

        <?php if (empty($albums)): ?>
            <p style="text-align:center;color:#888;">Belum ada foto dokumentasi.</p>
        <?php else: ?>
            <div class="agenda-album-grid">
                <?php foreach ($albums as $album):
                    $cover = wp_get_attachment_image_src($album['foto_ids'][0], 'medium');
                    ?>
                    <div class="agenda-album-card" onclick="agendaOpenAlbum(<?php echo (int) $album['id']; ?>)">
                        <?php if ($cover): ?>
                            <img src="<?php echo esc_url($cover[0]); ?>" alt="<?php echo esc_attr($album['title']); ?>">
                        <?php endif; ?>
                        <div class="agenda-album-info">
                            <h4><?php echo esc_html($album['title']); ?></h4>
                            <span><?php echo esc_html(agenda_format_tanggal_indo($album['tanggal'])); ?> &middot; <?php echo count($album['foto_ids']); ?> foto</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php foreach ($albums as $album): ?>
                <div class="agenda-lightbox" id="agenda-lightbox-<?php echo (int) $album['id']; ?>">
                    <span class="agenda-lightbox-close" onclick="agendaCloseAlbum(<?php echo (int) $album['id']; ?>)">&times;</span>
                    <div class="agenda-lightbox-track">
                        <?php foreach ($album['foto_ids'] as $fid):
                            $full = wp_get_attachment_image_src($fid, 'large');
                            if ($full): ?>
                                <img src="<?php echo esc_url($full[0]); ?>" alt="">
                            <?php endif;
                        endforeach; ?>
                    </div>
                    <div class="agenda-lightbox-caption">
                        <?php echo esc_html($album['title']); ?> &mdash; <?php echo esc_html(agenda_format_tanggal_indo($album['tanggal'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script>
      function agendaOpenAlbum(id) {
        var el = document.getElementById('agenda-lightbox-' + id);
        if (el) el.classList.add('active');
      }
      function agendaCloseAlbum(id) {
        var el = document.getElementById('agenda-lightbox-' + id);
        if (el) el.classList.remove('active');
      }
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('agenda_galeri', 'agenda_galeri_shortcode_render');

/* =========================================================================
   10. CUSTOM POST TYPE "Kepengurusan" (Data Pegawai)
   Menu terpisah di wp-admin untuk CRUD data pegawai: Nama, NIP,
   Jabatan, dan Jabatan di Kecamatan. Bisa diurutkan manual lewat
   kolom "Urutan" (drag & drop di daftar semua pegawai).
   ========================================================================= */
function kepengurusan_register_cpt() {
    register_post_type('kepengurusan', array(
        'labels' => array(
            'name'               => 'Kepengurusan',
            'singular_name'      => 'Pegawai',
            'add_new'            => 'Tambah Pegawai',
            'add_new_item'       => 'Tambah Data Pegawai',
            'edit_item'          => 'Edit Data Pegawai',
            'new_item'           => 'Pegawai Baru',
            'view_item'          => 'Lihat Data Pegawai',
            'all_items'          => 'Semua Pegawai',
            'search_items'       => 'Cari Pegawai',
            'not_found'          => 'Belum ada data pegawai.',
            'not_found_in_trash' => 'Tidak ada data pegawai di sampah.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-groups',
        'menu_position'       => 21,
        'supports'            => array('title', 'page-attributes', 'thumbnail'), // thumbnail = bisa pasang Featured Image (foto pegawai)
        'show_in_rest'        => false, // editor klasik, hindari isu blokir REST API
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'kepengurusan_register_cpt');

/* Pastikan tema mendukung Featured Image untuk post type Kepengurusan */
function kepengurusan_theme_support() {
    add_theme_support('post-thumbnails', array('kepengurusan', 'post', 'page'));
}
add_action('after_setup_theme', 'kepengurusan_theme_support');

/* Meta box: NIP, Jabatan, Jabatan di Kecamatan */
function kepengurusan_add_meta_box() {
    add_meta_box(
        'kepengurusan_detail',
        'Detail Pegawai (NIP, Jabatan, Jabatan di Kecamatan)',
        'kepengurusan_meta_box_html',
        'kepengurusan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'kepengurusan_add_meta_box');

function kepengurusan_meta_box_html($post) {
    wp_nonce_field('kepengurusan_save_meta', 'kepengurusan_meta_nonce');
    $nip           = get_post_meta($post->ID, '_pegawai_nip', true);
    $jabatan       = get_post_meta($post->ID, '_pegawai_jabatan', true);
    $jabatan_kec   = get_post_meta($post->ID, '_pegawai_jabatan_kec', true);
    ?>
    <p>
        <label><strong>NIP</strong></label><br>
        <input type="text" name="pegawai_nip" value="<?php echo esc_attr($nip); ?>" style="width:100%;max-width:400px;" placeholder="Contoh: 19850101 201001 1 001">
    </p>
    <p>
        <label><strong>Jabatan</strong></label><br>
        <input type="text" name="pegawai_jabatan" value="<?php echo esc_attr($jabatan); ?>" style="width:100%;max-width:400px;" placeholder="Contoh: Penata Muda Tk. I / III.b">
    </p>
    <p>
        <label><strong>Jabatan di Kecamatan</strong></label><br>
        <input type="text" name="pegawai_jabatan_kec" value="<?php echo esc_attr($jabatan_kec); ?>" style="width:100%;max-width:400px;" placeholder="Contoh: Kepala Seksi Pemerintahan">
    </p>
    <p style="color:#777;">
        Nama pegawai diisi di kotak <strong>Judul</strong> di bagian paling atas.
        Untuk urutan tampil di tabel, gunakan kotak <strong>Urutan (Order)</strong>
        di sisi kanan halaman ini — isi angka lebih kecil untuk tampil lebih dulu (misalnya Camat = 0, Sekcam = 1, dst).
    </p>
    <?php
}

function kepengurusan_save_meta($post_id) {
    if (!isset($_POST['kepengurusan_meta_nonce']) || !wp_verify_nonce($_POST['kepengurusan_meta_nonce'], 'kepengurusan_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['pegawai_nip'])) {
        update_post_meta($post_id, '_pegawai_nip', sanitize_text_field($_POST['pegawai_nip']));
    }
    if (isset($_POST['pegawai_jabatan'])) {
        update_post_meta($post_id, '_pegawai_jabatan', sanitize_text_field($_POST['pegawai_jabatan']));
    }
    if (isset($_POST['pegawai_jabatan_kec'])) {
        update_post_meta($post_id, '_pegawai_jabatan_kec', sanitize_text_field($_POST['pegawai_jabatan_kec']));
    }
}
add_action('save_post_kepengurusan', 'kepengurusan_save_meta');

/* Kolom tambahan di daftar "Semua Pegawai" biar gampang dilihat sekilas */
function kepengurusan_admin_columns($columns) {
    $new = array();
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['pegawai_nip']         = 'NIP';
            $new['pegawai_jabatan']     = 'Jabatan';
            $new['pegawai_jabatan_kec'] = 'Jabatan di Kecamatan';
        }
    }
    return $new;
}
add_filter('manage_kepengurusan_posts_columns', 'kepengurusan_admin_columns');

function kepengurusan_admin_column_content($column, $post_id) {
    if ($column === 'pegawai_nip') {
        echo esc_html(get_post_meta($post_id, '_pegawai_nip', true));
    }
    if ($column === 'pegawai_jabatan') {
        echo esc_html(get_post_meta($post_id, '_pegawai_jabatan', true));
    }
    if ($column === 'pegawai_jabatan_kec') {
        echo esc_html(get_post_meta($post_id, '_pegawai_jabatan_kec', true));
    }
}
add_action('manage_kepengurusan_posts_custom_column', 'kepengurusan_admin_column_content', 10, 2);

/* =========================================================================
   11. SHORTCODE [kepengurusan]
   Tempel di halaman "Profil" / "Kelembagaan" / "Struktur Organisasi".
   Menampilkan tabel: No, Nama, NIP, Jabatan, Jabatan di Kecamatan.
   Urut berdasarkan field "Urutan" yang diatur admin (menu_order).
   ========================================================================= */
function kepengurusan_css() {
    ?>
    <style>
      .kepengurusan-wrap { max-width:100%; width:100%; margin:0 auto; font-family:Arial,Helvetica,sans-serif; color:#222; box-sizing:border-box; }
      .kepengurusan-title { text-align:center; font-size:26px; font-weight:600; margin:10px 0 24px; }
      .kepengurusan-table-scroll { width:100%; overflow-x:auto; }
      table.kepengurusan-table { width:100%; border-collapse:collapse; font-size:14px; table-layout:fixed; }
      table.kepengurusan-table th { background:#fff; border-bottom:2px solid #ddd; padding:14px 10px; text-align:center; font-weight:700; }
      table.kepengurusan-table td { border-bottom:1px solid #eee; padding:14px 10px; vertical-align:top; word-wrap:break-word; overflow-wrap:break-word; }
      table.kepengurusan-table td.center, table.kepengurusan-table th.center { text-align:center; }
      table.kepengurusan-table td.kepengurusan-empty { text-align:center; color:#888; padding:24px 10px; }
      .kepengurusan-foto { width:60px; height:60px; border-radius:50%; object-fit:cover; display:block; margin:0 auto; }
      .kepengurusan-foto-kosong { width:60px; height:60px; border-radius:50%; background:#eee; display:flex; align-items:center; justify-content:center; margin:0 auto; color:#aaa; font-size:11px; }
      @media (max-width:700px) {
        table.kepengurusan-table { table-layout:auto; }
      }
    </style>
    <?php
}

function kepengurusan_shortcode_render() {
    ob_start();
    kepengurusan_css();

    $query = new WP_Query(array(
        'post_type'      => 'kepengurusan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    ));
    ?>
    <div class="kepengurusan-wrap">
        <div class="kepengurusan-title">Data Kepengurusan</div>

        <div class="kepengurusan-table-scroll">
            <table class="kepengurusan-table">
                <thead>
                    <tr>
                        <th class="center" style="width:5%;">No</th>
                        <th class="center" style="width:10%;">Foto</th>
                        <th style="width:25%;">Nama</th>
                        <th style="width:20%;">NIP</th>
                        <th style="width:20%;">Jabatan</th>
                        <th style="width:20%;">Jabatan di Kecamatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($query->have_posts()): $no = 1; ?>
                        <?php while ($query->have_posts()): $query->the_post();
                            $nip         = get_post_meta(get_the_ID(), '_pegawai_nip', true);
                            $jabatan     = get_post_meta(get_the_ID(), '_pegawai_jabatan', true);
                            $jabatan_kec = get_post_meta(get_the_ID(), '_pegawai_jabatan_kec', true);
                            ?>
                            <tr>
                                <td class="center"><?php echo $no++; ?></td>
                                <td class="center">
                                    <?php if (has_post_thumbnail()): ?>
                                        <img class="kepengurusan-foto" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                    <?php else: ?>
                                        <span class="kepengurusan-foto-kosong">Foto</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html(get_the_title()); ?></td>
                                <td><?php echo esc_html($nip ?: '-'); ?></td>
                                <td><?php echo esc_html($jabatan ?: '-'); ?></td>
                                <td><?php echo esc_html($jabatan_kec ?: '-'); ?></td>
                            </tr>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="kepengurusan-empty">Belum ada data pegawai.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('kepengurusan', 'kepengurusan_shortcode_render');

/* =========================================================================
   12. CUSTOM POST TYPE "Hero Slide"
   Buat slide banner di landing page (gambar background, judul,
   subjudul, tombol). Admin CRUD lewat menu wp-admin, urutan slide
   diatur lewat kotak "Urutan" (page-attributes), sama seperti Kepengurusan.
   ========================================================================= */
function hero_register_cpt() {
    register_post_type('hero_slide', array(
        'labels' => array(
            'name'               => 'Hero Banner',
            'singular_name'      => 'Slide',
            'add_new'            => 'Tambah Slide',
            'add_new_item'       => 'Tambah Slide Baru',
            'edit_item'          => 'Edit Slide',
            'new_item'           => 'Slide Baru',
            'view_item'          => 'Lihat Slide',
            'all_items'          => 'Semua Slide',
            'search_items'       => 'Cari Slide',
            'not_found'          => 'Belum ada slide.',
            'not_found_in_trash' => 'Tidak ada slide di sampah.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-images-alt2',
        'menu_position'       => 19,
        'supports'            => array('title', 'thumbnail', 'page-attributes'), // thumbnail = gambar background slide
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'hero_register_cpt');

function hero_theme_support() {
    add_theme_support('post-thumbnails', array('hero_slide'));
}
add_action('after_setup_theme', 'hero_theme_support');

/* Meta box: Subjudul, Teks Tombol, Link Tombol */
function hero_add_meta_box() {
    add_meta_box(
        'hero_detail',
        'Detail Slide (Subjudul & Tombol)',
        'hero_meta_box_html',
        'hero_slide',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'hero_add_meta_box');

function hero_meta_box_html($post) {
    wp_nonce_field('hero_save_meta', 'hero_meta_nonce');
    $subtitle    = get_post_meta($post->ID, '_hero_subtitle', true);
    $btn_text    = get_post_meta($post->ID, '_hero_button_text', true);
    $btn_url     = get_post_meta($post->ID, '_hero_button_url', true);
    $btn_text2   = get_post_meta($post->ID, '_hero_button_text2', true);
    $btn_url2    = get_post_meta($post->ID, '_hero_button_url2', true);
    ?>
    <p>
        <label><strong>Subjudul / Deskripsi Singkat</strong></label><br>
        <textarea name="hero_subtitle" rows="3" style="width:100%;max-width:600px;" placeholder="Contoh: Kabupaten Demak, Jawa Tengah"><?php echo esc_textarea($subtitle); ?></textarea>
    </p>
    <p>
        <label><strong>Tombol 1 - Teks</strong></label><br>
        <input type="text" name="hero_button_text" value="<?php echo esc_attr($btn_text); ?>" style="width:100%;max-width:300px;" placeholder="Contoh: Layanan Kami">
    </p>
    <p>
        <label><strong>Tombol 1 - Link (URL)</strong></label><br>
        <input type="text" name="hero_button_url" value="<?php echo esc_attr($btn_url); ?>" style="width:100%;max-width:500px;" placeholder="Contoh: /layanan atau https://...">
    </p>
    <p>
        <label><strong>Tombol 2 - Teks</strong> (opsional)</label><br>
        <input type="text" name="hero_button_text2" value="<?php echo esc_attr($btn_text2); ?>" style="width:100%;max-width:300px;" placeholder="Contoh: Tentang Kami">
    </p>
    <p>
        <label><strong>Tombol 2 - Link (URL)</strong> (opsional)</label><br>
        <input type="text" name="hero_button_url2" value="<?php echo esc_attr($btn_url2); ?>" style="width:100%;max-width:500px;">
    </p>
    <p style="color:#777;">
        Judul besar slide diisi di kotak <strong>Judul</strong> paling atas.
        Gambar background diatur lewat kotak <strong>Featured Image</strong> di sisi kanan.
        Urutan tampil slide diatur lewat kotak <strong>Urutan (Order)</strong> di sisi kanan.
    </p>
    <?php
}

function hero_save_meta($post_id) {
    if (!isset($_POST['hero_meta_nonce']) || !wp_verify_nonce($_POST['hero_meta_nonce'], 'hero_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = array('hero_subtitle', 'hero_button_text', 'hero_button_url', 'hero_button_text2', 'hero_button_url2');
    foreach ($fields as $f) {
        if (isset($_POST[$f])) {
            $value = ($f === 'hero_subtitle') ? sanitize_textarea_field($_POST[$f]) : sanitize_text_field($_POST[$f]);
            update_post_meta($post_id, '_' . $f, $value);
        }
    }
}
add_action('save_post_hero_slide', 'hero_save_meta');

/* =========================================================================
   13. SHORTCODE [hero_banner]
   Tempel di halaman depan (Home), idealnya di paling atas halaman.
   Slider full-width otomatis geser tiap beberapa detik, ada tombol
   panah kiri/kanan dan titik navigasi di bawah.
   ========================================================================= */
function hero_banner_css() {
    ?>
    <style>
      .hero-banner-outer {
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        width: 100vw;
        max-width: 100vw;
        overflow: hidden;
      }
      /* Paksa elemen pembungkus tema (yang sering punya overflow:hidden
         dan bikin foto "lebar penuh" ke-potong) supaya tidak nge-clip. */
      .entry-content,
      .wp-block-post-content,
      .wp-site-blocks,
      main,
      #main,
      .site-main,
      .content-area {
        overflow: visible !important;
      }
      .hero-banner-slider {
        position: relative;
        width: 100%;
        height: 60vh;
        min-height: 380px;
        max-height: 640px;
      }
      .hero-slide {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0;
        transition: opacity 0.9s ease-in-out;
        display: flex;
        align-items: center;
      }
      .hero-slide.active { opacity: 1; z-index: 1; }
      .hero-slide::before {
        content: "";
        position: absolute;
        top:0; left:0; width:100%; height:100%;
        background: linear-gradient(90deg, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.35) 55%, rgba(0,0,0,0.15) 100%);
      }
      .hero-slide-content {
        position: relative;
        z-index: 2;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 40px;
        color: #fff;
        font-family: Arial, Helvetica, sans-serif;
      }
      .hero-slide-content h2 {
        font-size: 40px;
        font-weight: 800;
        margin: 0 0 14px;
        line-height: 1.2;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
      }
      .hero-slide-content p {
        font-size: 17px;
        margin: 0 0 26px;
        max-width: 550px;
        opacity: 0.95;
      }
      .hero-btn-row { display: flex; gap: 14px; flex-wrap: wrap; }
      .hero-btn {
        display: inline-block;
        padding: 12px 26px;
        border-radius: 4px;
        font-weight: 700;
        text-decoration: none;
        font-size: 14px;
        transition: opacity 0.2s;
      }
      .hero-btn:hover { opacity: 0.85; }
      .hero-btn-primary { background: #1abc9c; color: #fff; }
      .hero-btn-secondary { background: transparent; color: #fff; border: 2px solid #fff; }

      .hero-nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        background: rgba(0,0,0,0.35);
        border: none;
        color: #fff;
        width: 58px; height: 58px;
        border-radius: 50%;
        font-size: 13px;
        font-weight: 700;
        text-transform: lowercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-family: Arial, sans-serif;
      }
      .hero-nav-arrow:hover { background: rgba(0,0,0,0.55); }
      .hero-nav-prev { left: 20px; }
      .hero-nav-next { right: 20px; }

      .hero-dots {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 3;
        display: flex;
        gap: 10px;
      }
      .hero-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        border: none;
        padding: 0;
      }
      .hero-dot.active { background: #fff; }

      @media (max-width: 700px) {
        .hero-banner-slider { height: 70vh; min-height: 420px; }
        .hero-slide-content h2 { font-size: 26px; }
        .hero-slide-content p { font-size: 14px; }
        .hero-nav-arrow { width: 36px; height: 36px; font-size: 16px; }
      }
    </style>
    <?php
}

function hero_banner_shortcode_render() {
    ob_start();

    $query = new WP_Query(array(
        'post_type'      => 'hero_slide',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ));

    if (!$query->have_posts()) {
        if (current_user_can('edit_posts')) {
            return '<p style="text-align:center;color:#888;padding:30px;border:1px dashed #ccc;">Belum ada Hero Slide. Tambahkan lewat menu <strong>Hero Banner &rarr; Tambah Slide</strong> di wp-admin.</p>';
        }
        return '';
    }

    hero_banner_css();
    $slides = array();
    while ($query->have_posts()) {
        $query->the_post();
        $bg = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : '';
        $slides[] = array(
            'id'          => get_the_ID(),
            'title'       => get_the_title(),
            'subtitle'    => get_post_meta(get_the_ID(), '_hero_subtitle', true),
            'bg'          => $bg,
            'btn_text'    => get_post_meta(get_the_ID(), '_hero_button_text', true),
            'btn_url'     => get_post_meta(get_the_ID(), '_hero_button_url', true),
            'btn_text2'   => get_post_meta(get_the_ID(), '_hero_button_text2', true),
            'btn_url2'    => get_post_meta(get_the_ID(), '_hero_button_url2', true),
        );
    }
    wp_reset_postdata();
    $uid = 'hero-' . mt_rand(1000, 9999); // biar aman kalau shortcode dipasang lebih dari 1x di halaman berbeda
    ?>
    <div class="hero-banner-outer">
        <div class="hero-banner-slider" id="<?php echo esc_attr($uid); ?>">
            <?php foreach ($slides as $i => $slide): ?>
                <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>" style="background-image:url('<?php echo esc_url($slide['bg']); ?>');">
                    <div class="hero-slide-content">
                        <h2><?php echo esc_html($slide['title']); ?></h2>
                        <?php if ($slide['subtitle']): ?>
                            <p><?php echo esc_html($slide['subtitle']); ?></p>
                        <?php endif; ?>
                        <div class="hero-btn-row">
                            <?php if ($slide['btn_text'] && $slide['btn_url']): ?>
                                <a href="<?php echo esc_url($slide['btn_url']); ?>" class="hero-btn hero-btn-primary"><?php echo esc_html($slide['btn_text']); ?></a>
                            <?php endif; ?>
                            <?php if ($slide['btn_text2'] && $slide['btn_url2']): ?>
                                <a href="<?php echo esc_url($slide['btn_url2']); ?>" class="hero-btn hero-btn-secondary"><?php echo esc_html($slide['btn_text2']); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($slides) > 1): ?>
                <button type="button" class="hero-nav-arrow hero-nav-prev" onclick="heroPrev_<?php echo esc_js($uid); ?>()">Prev</button>
                <button type="button" class="hero-nav-arrow hero-nav-next" onclick="heroNext_<?php echo esc_js($uid); ?>()">Next</button>
                <div class="hero-dots">
                    <?php foreach ($slides as $i => $slide): ?>
                        <button type="button" class="hero-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="heroGoTo_<?php echo esc_js($uid); ?>(<?php echo (int) $i; ?>)"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (count($slides) > 1): ?>
    <script>
    (function(){
        var wrap = document.getElementById('<?php echo esc_js($uid); ?>');
        if (!wrap) return;
        var slides = wrap.querySelectorAll('.hero-slide');
        var dots = wrap.querySelectorAll('.hero-dot');
        var current = 0;
        var timer;

        function show(idx) {
            slides.forEach(function(s, i){ s.classList.toggle('active', i === idx); });
            dots.forEach(function(d, i){ d.classList.toggle('active', i === idx); });
            current = idx;
        }
        function next() { show((current + 1) % slides.length); }
        function prev() { show((current - 1 + slides.length) % slides.length); }
        function goTo(idx) { show(idx); resetTimer(); }
        function resetTimer() {
            clearInterval(timer);
            timer = setInterval(next, 5000);
        }

        window['heroNext_<?php echo esc_js($uid); ?>'] = function(){ next(); resetTimer(); };
        window['heroPrev_<?php echo esc_js($uid); ?>'] = function(){ prev(); resetTimer(); };
        window['heroGoTo_<?php echo esc_js($uid); ?>'] = goTo;

        resetTimer();
    })();
    </script>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}
add_shortcode('hero_banner', 'hero_banner_shortcode_render');

/* =========================================================================
   14. SHORTCODE [struktur_organisasi]
   Slider foto anggota kecamatan (nama + jabatan nempel di bawah foto,
   bisa digeser horizontal). AMBIL DATA DARI FITUR KEPENGURUSAN YANG
   SUDAH ADA (post type "kepengurusan") - jadi admin cukup input data
   pegawai SEKALI di menu Kepengurusan, otomatis muncul juga di sini.

   Cara pakai di halaman:
   [struktur_organisasi]
   [struktur_organisasi title="Struktur Organisasi Kantor Kecamatan Kebonagung" hashtag="#KEBONAGUNGSENGKUYUNG"]
   ========================================================================= */
function struktur_organisasi_css() {
    ?>
    <style>
      .struktur-wrap { max-width:100%; width:100%; margin:40px auto; font-family:Arial,Helvetica,sans-serif; box-sizing:border-box; padding:0 20px; }
      .struktur-hashtag { text-align:center; color:#1abc9c; font-weight:700; letter-spacing:2px; font-size:13px; margin-bottom:10px; }
      .struktur-title { text-align:center; color:#1e7a5f; font-weight:800; font-size:32px; margin:0 auto 36px; max-width:800px; line-height:1.3; }

      .struktur-slider-outer { position:relative; }
      .struktur-track {
        display:flex;
        gap:18px;
        overflow-x:auto;
        scroll-snap-type:x mandatory;
        padding:6px 6px 16px;
        scrollbar-width:thin;
      }
      .struktur-card {
        position:relative;
        flex:0 0 220px;
        height:300px;
        border-radius:10px;
        overflow:hidden;
        background:#ddd;
        background-size:cover;
        background-position:center top;
        scroll-snap-align:start;
        box-shadow:0 2px 10px rgba(0,0,0,0.12);
      }
      .struktur-card::after {
        content:"";
        position:absolute; left:0; bottom:0; width:100%; height:65%;
        background:linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.0) 100%);
      }
      .struktur-card-info {
        position:absolute; left:0; bottom:0; width:100%;
        padding:14px 14px 16px;
        z-index:2;
        color:#fff;
      }
      .struktur-card-info .nama { font-weight:700; font-size:15px; margin:0 0 3px; line-height:1.25; }
      .struktur-card-info .jabatan { font-size:13px; opacity:0.9; margin:0; }
      .struktur-card-noimg { display:flex; align-items:center; justify-content:center; color:#999; font-size:13px; height:100%; }

      .struktur-nav-arrow {
        position:absolute; top:50%; transform:translateY(-50%);
        background:#fff; border:1px solid #ddd; color:#333;
        width:40px; height:40px; border-radius:50%;
        font-size:16px; cursor:pointer; z-index:3;
        box-shadow:0 2px 6px rgba(0,0,0,0.15);
        display:flex; align-items:center; justify-content:center;
      }
      .struktur-nav-arrow:hover { background:#f2f2f2; }
      .struktur-nav-prev { left:-14px; }
      .struktur-nav-next { right:-14px; }

      @media (max-width:700px) {
        .struktur-title { font-size:22px; }
        .struktur-card { flex-basis:160px; height:230px; }
        .struktur-nav-arrow { display:none; }
      }
    </style>
    <?php
}

function struktur_organisasi_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'title'   => 'Struktur Organisasi Kantor Kecamatan',
        'hashtag' => '',
    ), $atts, 'struktur_organisasi');

    ob_start();

    $query = new WP_Query(array(
        'post_type'      => 'kepengurusan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    ));

    if (!$query->have_posts()) {
        if (current_user_can('edit_posts')) {
            return '<p style="text-align:center;color:#888;padding:30px;border:1px dashed #ccc;">Belum ada data pegawai. Tambahkan lewat menu <strong>Kepengurusan &rarr; Tambah Pegawai</strong> di wp-admin (isi Nama, Jabatan, dan Featured Image untuk foto).</p>';
        }
        return '';
    }

    struktur_organisasi_css();
    $uid = 'struktur-' . mt_rand(1000, 9999);
    ?>
    <div class="struktur-wrap">
        <?php if ($atts['hashtag']): ?>
            <div class="struktur-hashtag"><?php echo esc_html($atts['hashtag']); ?></div>
        <?php endif; ?>
        <div class="struktur-title"><?php echo esc_html($atts['title']); ?></div>

        <div class="struktur-slider-outer">
            <button type="button" class="struktur-nav-arrow struktur-nav-prev" onclick="strukturScroll_<?php echo esc_js($uid); ?>(-1)">&#10094;</button>
            <div class="struktur-track" id="<?php echo esc_attr($uid); ?>">
                <?php while ($query->have_posts()): $query->the_post();
                    $jabatan_kec = get_post_meta(get_the_ID(), '_pegawai_jabatan_kec', true);
                    $jabatan     = get_post_meta(get_the_ID(), '_pegawai_jabatan', true);
                    $label_jabatan = $jabatan_kec ? $jabatan_kec : $jabatan;
                    $foto_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'medium_large') : '';
                    ?>
                    <div class="struktur-card" style="<?php echo $foto_url ? "background-image:url('" . esc_url($foto_url) . "');" : ''; ?>">
                        <?php if (!$foto_url): ?>
                            <div class="struktur-card-noimg">Belum ada foto</div>
                        <?php endif; ?>
                        <div class="struktur-card-info">
                            <p class="nama"><?php echo esc_html(get_the_title()); ?></p>
                            <?php if ($label_jabatan): ?>
                                <p class="jabatan">- <?php echo esc_html($label_jabatan); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <button type="button" class="struktur-nav-arrow struktur-nav-next" onclick="strukturScroll_<?php echo esc_js($uid); ?>(1)">&#10095;</button>
        </div>
    </div>

    <script>
    (function(){
        var track = document.getElementById('<?php echo esc_js($uid); ?>');
        if (!track) return;
        window['strukturScroll_<?php echo esc_js($uid); ?>'] = function(dir){
            var cardWidth = track.querySelector('.struktur-card') ? track.querySelector('.struktur-card').offsetWidth + 18 : 240;
            track.scrollBy({ left: dir * cardWidth * 2, behavior: 'smooth' });
        };
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('struktur_organisasi', 'struktur_organisasi_shortcode_render');

/* =========================================================================
   15. TAXONOMY "Kategori Layanan" (dengan ikon)
   Ini yang jadi 6 kotak kategori di grid (Administrasi Kependudukan,
   Pencatatan Sipil, dst). Admin bisa tambah kategori baru + pilih ikon
   (nama class Dashicon, sudah bawaan WordPress, gratis dipakai).
   Daftar nama ikon bisa dicek di: https://developer.wordpress.org/resource/dashicons/
   ========================================================================= */
function kl_register_taxonomy() {
    register_taxonomy('kategori_layanan', 'layanan', array(
        'label'             => 'Kategori Layanan',
        'labels'            => array(
            'name'          => 'Kategori Layanan',
            'singular_name' => 'Kategori Layanan',
            'add_new_item'  => 'Tambah Kategori Layanan',
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => false,
        'query_var'         => true,
    ));
}
add_action('init', 'kl_register_taxonomy');

/* Field tambahan "Ikon" saat Tambah Kategori Baru */
function kl_add_icon_field() {
    ?>
    <div class="form-field">
        <label for="kl_icon">Ikon (nama Dashicon)</label>
        <input type="text" name="kl_icon" id="kl_icon" value="" placeholder="Contoh: dashicons-id-alt">
        <p>Lihat daftar nama ikon di <a href="https://developer.wordpress.org/resource/dashicons/" target="_blank">developer.wordpress.org/resource/dashicons</a>. Kosongkan kalau tidak mau pakai ikon.</p>
    </div>
    <?php
}
add_action('kategori_layanan_add_form_fields', 'kl_add_icon_field');

/* Field tambahan "Ikon" saat Edit Kategori */
function kl_edit_icon_field($term) {
    $icon = get_term_meta($term->term_id, 'kl_icon', true);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="kl_icon">Ikon (nama Dashicon)</label></th>
        <td>
            <input type="text" name="kl_icon" id="kl_icon" value="<?php echo esc_attr($icon); ?>" placeholder="Contoh: dashicons-id-alt">
            <p class="description">Lihat daftar nama ikon di <a href="https://developer.wordpress.org/resource/dashicons/" target="_blank">developer.wordpress.org/resource/dashicons</a>.</p>
        </td>
    </tr>
    <?php
}
add_action('kategori_layanan_edit_form_fields', 'kl_edit_icon_field');

function kl_save_icon_field($term_id) {
    if (isset($_POST['kl_icon'])) {
        update_term_meta($term_id, 'kl_icon', sanitize_text_field($_POST['kl_icon']));
    }
}
add_action('created_kategori_layanan', 'kl_save_icon_field');
add_action('edited_kategori_layanan', 'kl_save_icon_field');

/* =========================================================================
   16. CUSTOM POST TYPE "Layanan"
   Satu layanan = satu jenis surat/pelayanan (misal "Surat Keterangan
   Ahli Waris"). Admin isi Deskripsi Singkat, Alur/Prosedur (per baris
   = 1 langkah), Syarat & Ketentuan (per baris = 1 syarat), dan Tarif.
   Kategori dipilih lewat kotak "Kategori Layanan" di sisi kanan
   (otomatis muncul karena taxonomy-nya hierarchical).
   ========================================================================= */
function layanan_register_cpt() {
    register_post_type('layanan', array(
        'labels' => array(
            'name'               => 'Layanan',
            'singular_name'      => 'Layanan',
            'add_new'            => 'Tambah Layanan',
            'add_new_item'       => 'Tambah Layanan Baru',
            'edit_item'          => 'Edit Layanan',
            'all_items'          => 'Semua Layanan',
            'search_items'       => 'Cari Layanan',
            'not_found'          => 'Belum ada layanan.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-clipboard',
        'menu_position'       => 22,
        'supports'            => array('title', 'page-attributes'),
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'layanan_register_cpt');

function layanan_add_meta_box() {
    add_meta_box('layanan_detail', 'Detail Layanan', 'layanan_meta_box_html', 'layanan', 'normal', 'high');
}
add_action('add_meta_boxes', 'layanan_add_meta_box');

function layanan_meta_box_html($post) {
    wp_nonce_field('layanan_save_meta', 'layanan_meta_nonce');
    $deskripsi = get_post_meta($post->ID, '_layanan_deskripsi', true);
    $alur      = get_post_meta($post->ID, '_layanan_alur', true);
    $syarat    = get_post_meta($post->ID, '_layanan_syarat', true);
    $tarif     = get_post_meta($post->ID, '_layanan_tarif', true);
    $pdf_id    = get_post_meta($post->ID, '_layanan_pdf_id', true);
    ?>
    <p>
        <label><strong>Deskripsi Singkat</strong> (muncul di kartu daftar layanan)</label><br>
        <textarea name="layanan_deskripsi" rows="2" style="width:100%;max-width:700px;"><?php echo esc_textarea($deskripsi); ?></textarea>
    </p>
    <p>
        <label><strong>Alur / Prosedur Penggunaan</strong> — 1 baris = 1 langkah</label><br>
        <textarea name="layanan_alur" rows="6" style="width:100%;max-width:700px;" placeholder="Menyiapkan dokumen kematian dan identitas seluruh ahli waris&#10;Mengurus surat pengantar dari Desa/Kelurahan&#10;Mengajukan permohonan ke Kecamatan beserta seluruh berkas"><?php echo esc_textarea($alur); ?></textarea>
    </p>
    <p>
        <label><strong>Syarat dan Ketentuan</strong> — 1 baris = 1 syarat</label><br>
        <textarea name="layanan_syarat" rows="6" style="width:100%;max-width:700px;" placeholder="Akta kematian atau surat keterangan kematian dari Desa/Kelurahan&#10;Surat pengantar dari Desa/Kelurahan&#10;Fotokopi KTP dan KK seluruh ahli waris"><?php echo esc_textarea($syarat); ?></textarea>
    </p>
    <p>
        <label><strong>Tarif</strong></label><br>
        <input type="text" name="layanan_tarif" value="<?php echo esc_attr($tarif); ?>" style="width:100%;max-width:300px;" placeholder="Contoh: GRATIS atau Rp 25.000">
    </p>
    <p>
        <label><strong>PDF SOP / Dokumen Panduan</strong></label><br>
        <span id="layanan-pdf-preview" style="display:block;margin-bottom:8px;">
            <?php if ($pdf_id && get_attached_file($pdf_id)): ?>
                <span class="dashicons dashicons-media-document"></span>
                <a href="<?php echo esc_url(wp_get_attachment_url($pdf_id)); ?>" target="_blank"><?php echo esc_html(basename(get_attached_file($pdf_id))); ?></a>
                &nbsp;<button type="button" class="button" id="layanan-pdf-remove">Hapus</button>
            <?php else: ?>
                <em style="color:#888;">Belum ada file PDF dipilih.</em>
            <?php endif; ?>
        </span>
        <input type="hidden" name="layanan_pdf_id" id="layanan_pdf_id" value="<?php echo esc_attr($pdf_id); ?>">
        <button type="button" class="button" id="layanan-pilih-pdf">Pilih / Ganti File PDF</button>
    </p>
    <p style="color:#777;">Judul layanan diisi di kotak Judul paling atas. Pilih kategori di kotak "Kategori Layanan" di sisi kanan.</p>
    <?php
}

function layanan_save_meta($post_id) {
    if (!isset($_POST['layanan_meta_nonce']) || !wp_verify_nonce($_POST['layanan_meta_nonce'], 'layanan_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['layanan_deskripsi'])) update_post_meta($post_id, '_layanan_deskripsi', sanitize_textarea_field($_POST['layanan_deskripsi']));
    if (isset($_POST['layanan_alur'])) update_post_meta($post_id, '_layanan_alur', sanitize_textarea_field($_POST['layanan_alur']));
    if (isset($_POST['layanan_syarat'])) update_post_meta($post_id, '_layanan_syarat', sanitize_textarea_field($_POST['layanan_syarat']));
    if (isset($_POST['layanan_tarif'])) update_post_meta($post_id, '_layanan_tarif', sanitize_text_field($_POST['layanan_tarif']));
    if (isset($_POST['layanan_pdf_id'])) {
        $pdf_id = intval($_POST['layanan_pdf_id']);
        if ($pdf_id > 0) {
            update_post_meta($post_id, '_layanan_pdf_id', $pdf_id);
        } else {
            delete_post_meta($post_id, '_layanan_pdf_id');
        }
    }
}
add_action('save_post_layanan', 'layanan_save_meta');

/* Script admin: tombol "Pilih File PDF" pakai Media Library bawaan WordPress,
   sama seperti pemilih foto di Agenda - aman dari isu blokir WAF karena ini
   cuma jalan di layar edit, tidak disimpan sebagai konten halaman. */
function layanan_admin_enqueue($hook) {
    global $post_type;
    if ($post_type !== 'layanan') return;
    if (!in_array($hook, array('post.php', 'post-new.php'), true)) return;

    wp_enqueue_media();
    wp_enqueue_script('jquery');

    $inline_js = "
    jQuery(function(\$){
        var frame;
        \$('#layanan-pilih-pdf').on('click', function(e){
            e.preventDefault();
            frame = wp.media({
                title: 'Pilih File PDF SOP',
                multiple: false,
                library: { type: 'application/pdf' },
                button: { text: 'Gunakan File Ini' }
            });
            frame.on('select', function(){
                var attachment = frame.state().get('selection').first().toJSON();
                \$('#layanan_pdf_id').val(attachment.id);
                var filename = attachment.filename ? attachment.filename : attachment.url.split('/').pop();
                \$('#layanan-pdf-preview').html(
                    '<span class=\"dashicons dashicons-media-document\"></span> ' +
                    '<a href=\"'+attachment.url+'\" target=\"_blank\">'+filename+'</a> ' +
                    '<button type=\"button\" class=\"button\" id=\"layanan-pdf-remove\">Hapus</button>'
                );
            });
            frame.open();
        });
        \$(document).on('click', '#layanan-pdf-remove', function(){
            \$('#layanan_pdf_id').val('');
            \$('#layanan-pdf-preview').html('<em style=\"color:#888;\">Belum ada file PDF dipilih.</em>');
        });
    });
    ";
    wp_add_inline_script('jquery', $inline_js);
}
add_action('admin_enqueue_scripts', 'layanan_admin_enqueue');

/* =========================================================================
   17. PENGATURAN INFO KONTAK & JAM OPERASIONAL (Settings > Info Layanan)
   Data ini SAMA untuk semua layanan (hotline, alamat, jam buka, dst),
   jadi cukup diisi SEKALI di sini, bukan per-layanan.
   Disimpan lewat form POST biasa ke admin-post.php (BUKAN REST API),
   jadi aman dari isu blokir WAF.
   ========================================================================= */
function layanan_info_add_settings_page() {
    add_options_page('Info Layanan', 'Info Layanan', 'manage_options', 'layanan-info', 'layanan_info_settings_page_html');
}
add_action('admin_menu', 'layanan_info_add_settings_page');

function layanan_info_get($key, $default = '') {
    $opt = get_option('layanan_info_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

function layanan_info_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    ?>
    <div class="wrap">
        <h1>Info Kontak &amp; Jam Operasional Layanan</h1>
        <?php if ($updated): ?><div class="notice notice-success"><p>Pengaturan tersimpan.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="layanan_info_save">
            <?php wp_nonce_field('layanan_info_save_nonce', 'layanan_info_nonce'); ?>
            <table class="form-table">
                <tr><th><label>Hotline</label></th><td><input type="text" name="hotline" class="regular-text" value="<?php echo esc_attr(layanan_info_get('hotline')); ?>" placeholder="(0815) 2223 312"></td></tr>
                <tr><th><label>Alamat</label></th><td><input type="text" name="alamat" class="regular-text" value="<?php echo esc_attr(layanan_info_get('alamat')); ?>" placeholder="Jl. Raya Demak-Kudus KM 12, Kebonagung, Demak"></td></tr>
                <tr><th><label>Telepon</label></th><td><input type="text" name="telepon" class="regular-text" value="<?php echo esc_attr(layanan_info_get('telepon')); ?>"></td></tr>
                <tr><th><label>Email</label></th><td><input type="email" name="email" class="regular-text" value="<?php echo esc_attr(layanan_info_get('email')); ?>"></td></tr>
                <tr><th><label>Link Google Maps</label></th><td><input type="url" name="gmaps" class="regular-text" value="<?php echo esc_attr(layanan_info_get('gmaps')); ?>" placeholder="https://maps.google.com/..."></td></tr>
                <tr><th><label>Jam Senin - Kamis</label></th><td><input type="text" name="jam1" class="regular-text" value="<?php echo esc_attr(layanan_info_get('jam1', '07.30 - 15.30 WIB')); ?>"></td></tr>
                <tr><th><label>Jam Jumat</label></th><td><input type="text" name="jam2" class="regular-text" value="<?php echo esc_attr(layanan_info_get('jam2', '07.30 - 15.00 WIB')); ?>"></td></tr>
                <tr><th><label>Sabtu - Minggu</label></th><td><input type="text" name="jam3" class="regular-text" value="<?php echo esc_attr(layanan_info_get('jam3', 'Tutup')); ?>"></td></tr>
            </table>
            <?php submit_button('Simpan Pengaturan'); ?>
        </form>
    </div>
    <?php
}

function layanan_info_save_handler() {
    if (!isset($_POST['layanan_info_nonce']) || !wp_verify_nonce($_POST['layanan_info_nonce'], 'layanan_info_save_nonce')) {
        wp_die('Nonce tidak valid.');
    }
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');

    $data = array(
        'hotline' => sanitize_text_field($_POST['hotline'] ?? ''),
        'alamat'  => sanitize_text_field($_POST['alamat'] ?? ''),
        'telepon' => sanitize_text_field($_POST['telepon'] ?? ''),
        'email'   => sanitize_email($_POST['email'] ?? ''),
        'gmaps'   => esc_url_raw($_POST['gmaps'] ?? ''),
        'jam1'    => sanitize_text_field($_POST['jam1'] ?? ''),
        'jam2'    => sanitize_text_field($_POST['jam2'] ?? ''),
        'jam3'    => sanitize_text_field($_POST['jam3'] ?? ''),
    );
    update_option('layanan_info_settings', $data);
    wp_redirect(admin_url('options-general.php?page=layanan-info&updated=1'));
    exit;
}
add_action('admin_post_layanan_info_save', 'layanan_info_save_handler');

/* =========================================================================
   18. CSS untuk section Layanan (tema biru sesuai referensi)
   ========================================================================= */
function layanan_css() {
    wp_enqueue_style('dashicons'); // supaya ikon Dashicons tampil juga di halaman depan
    ?>
    <style>
      .layanan-wrap { max-width:100%; width:100%; margin:30px auto; font-family:Arial,Helvetica,sans-serif; color:#1f2937; box-sizing:border-box; padding:0 20px; }

      /* --- Grid kategori (header biru + 6 kotak) --- */
      .lk-grid { display:grid; grid-template-columns:1fr 1.6fr; gap:24px; align-items:stretch; }
      .lk-header { background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:16px; padding:36px 32px; color:#fff; display:flex; flex-direction:column; justify-content:center; }
      .lk-header .lk-label { font-size:14px; opacity:0.85; margin-bottom:6px; }
      .lk-header h2 { font-size:28px; font-weight:800; margin:0 0 14px; }
      .lk-header p { font-size:14px; line-height:1.6; opacity:0.92; margin:0 0 18px; }
      .lk-header a.lk-more { color:#fff; font-weight:700; text-decoration:underline; font-size:14px; }

      .lk-categories { display:grid; grid-template-columns:1fr 1fr; gap:14px 28px; }
      .lk-cat { display:flex; gap:14px; align-items:flex-start; text-decoration:none; color:inherit; padding:10px; border-radius:10px; transition:background 0.15s; }
      .lk-cat:hover { background:#f3f6fb; }
      .lk-cat-icon { flex:0 0 46px; width:46px; height:46px; border-radius:10px; background:#eaf3ee; color:#1f7a4d; display:flex; align-items:center; justify-content:center; font-size:20px; }
      .lk-cat-icon .dashicons { width:22px; height:22px; font-size:22px; }
      .lk-cat-text h4 { margin:0 0 4px; font-size:15px; font-weight:700; color:#111827; }
      .lk-cat-text p { margin:0; font-size:13px; color:#6b7280; line-height:1.5; }

      @media (max-width:800px) {
        .lk-grid, .lk-categories { grid-template-columns:1fr; }
      }

      /* --- Daftar layanan (list mode) --- */
      .ll-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:18px; margin-top:20px; }
      .ll-card { display:block; text-decoration:none; color:inherit; border:1px solid #e5e7eb; border-radius:12px; padding:20px; transition:box-shadow 0.15s, transform 0.15s; }
      .ll-card:hover { box-shadow:0 6px 20px rgba(0,0,0,0.08); transform:translateY(-2px); }
      .ll-card h4 { margin:0 0 8px; font-size:16px; color:#123c24; }
      .ll-card p { margin:0; font-size:13px; color:#6b7280; line-height:1.5; }
      .ll-back { display:inline-block; margin-bottom:20px; color:#1f7a4d; text-decoration:none; font-weight:600; font-size:14px; }

      /* --- Detail layanan: Alur/Prosedur --- */
      .ld-section { margin-bottom:34px; }
      .ld-section-title { display:flex; align-items:center; gap:10px; font-size:19px; font-weight:800; margin-bottom:18px; color:#111827; }
      .ld-section-title .ld-icon-box { width:34px; height:34px; border-radius:8px; background:#eaf3ee; color:#1f7a4d; display:flex; align-items:center; justify-content:center; }

      .ld-alur-item { display:flex; gap:16px; margin-bottom:0; }
      .ld-alur-num { flex:0 0 36px; width:36px; height:36px; border-radius:50%; background:#123c24; color:#fff; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:14px; position:relative; z-index:2; }
      .ld-alur-line { flex:0 0 36px; display:flex; justify-content:center; }
      .ld-alur-line::after { content:""; width:2px; flex:1; background:#d7dee9; }
      .ld-alur-box { flex:1; background:#f9fafb; border:1px solid #edf0f4; border-radius:10px; padding:14px 18px; margin-bottom:14px; font-size:14px; }
      .ld-alur-row { display:flex; }
      .ld-alur-row:last-child .ld-alur-line::after { display:none; }

      /* --- Detail layanan: Syarat --- */
      .ld-syarat-box { border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; }
      .ld-syarat-note { background:#f9fafb; padding:14px 20px; font-size:13px; color:#6b7280; }
      .ld-syarat-item { display:flex; align-items:center; gap:14px; padding:16px 20px; border-top:1px solid #eef0f3; font-size:14px; }
      .ld-syarat-num { flex:0 0 26px; width:26px; height:26px; border-radius:50%; background:#eaf3ee; color:#1f7a4d; font-weight:700; font-size:12px; display:flex; align-items:center; justify-content:center; }

      /* --- Detail layanan: Kontak & Tarif --- */
      .ld-hotline { background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:14px; padding:20px 26px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; color:#fff; margin-bottom:20px; }
      .ld-hotline-left { display:flex; align-items:center; gap:16px; }
      .ld-hotline-icon { width:52px; height:52px; border-radius:50%; background:rgba(255,255,255,0.18); display:flex; align-items:center; justify-content:center; font-size:22px; }
      .ld-hotline-label { font-size:13px; opacity:0.85; }
      .ld-hotline-value { font-size:19px; font-weight:800; }
      .ld-hotline-btn { background:#fff; color:#123c24; font-weight:700; padding:10px 22px; border-radius:8px; text-decoration:none; font-size:14px; }

      .ld-two-col { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:20px; }
      .ld-box { border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; }
      .ld-box-header { padding:12px 18px; font-weight:700; font-size:13px; display:flex; align-items:center; gap:8px; }
      .ld-box-header.jam { background:#fff6ea; color:#b45309; }
      .ld-box-header.tarif { background:#eaf3ee; color:#1f7a4d; }
      .ld-jam-row { display:flex; justify-content:space-between; padding:12px 18px; border-top:1px solid #f1f1f1; font-size:14px; }
      .ld-jam-row .tutup { color:#dc2626; font-weight:700; }
      .ld-tarif-value { text-align:center; padding:26px 18px; }
      .ld-tarif-value .angka { font-size:26px; font-weight:800; color:#1f7a4d; }
      .ld-tarif-value .ket { font-size:13px; color:#6b7280; margin-top:4px; }

      .ld-info-list { border:1px solid #e5e7eb; border-radius:12px; overflow:hidden; }
      .ld-pdf-box { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:18px 22px; margin-bottom:20px; }
      .ld-pdf-left { display:flex; align-items:center; gap:14px; }
      .ld-pdf-icon { width:44px; height:44px; border-radius:10px; background:#fde8e8; color:#dc2626; display:flex; align-items:center; justify-content:center; font-size:20px; }
      .ld-pdf-title { font-weight:700; font-size:14px; color:#111827; }
      .ld-pdf-sub { font-size:12px; color:#6b7280; }
      .ld-pdf-btn { background:#123c24; color:#fff; font-weight:700; padding:10px 20px; border-radius:8px; text-decoration:none; font-size:13px; white-space:nowrap; }
      .ld-info-row { display:flex; align-items:center; gap:14px; padding:14px 18px; border-top:1px solid #f1f1f1; font-size:14px; }
      .ld-info-row:first-child { border-top:none; }
      .ld-info-row .ld-info-icon { color:#1f7a4d; width:20px; text-align:center; }
      .ld-info-row .ld-info-label { flex:0 0 110px; color:#6b7280; font-size:13px; }
      .ld-info-row a { color:#1f7a4d; text-decoration:none; }

      @media (max-width:700px) {
        .ld-two-col { grid-template-columns:1fr; }
        .ld-hotline { flex-direction:column; align-items:flex-start; }
      }
    </style>
    <?php
}

/* =========================================================================
   19. SHORTCODE [layanan_kategori]
   Header biru "Pelayanan Kecamatan" + grid 6 kategori (gambar 1).
   Setiap kotak kategori link ke halaman daftar layanan (atribut list_page).

   Cara pakai:
   [layanan_kategori list_page="/semua-layanan" label="Layanan" title="Pelayanan Kecamatan" desc="Temukan layanan..." link_text="Lihat Semua"]
   ========================================================================= */
function layanan_kategori_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'list_page' => '',
        'label'     => 'Layanan',
        'title'     => 'Pelayanan Kecamatan',
        'desc'      => 'Temukan layanan administrasi dan pengesahan dokumen yang tersedia di kecamatan.',
        'link_text' => 'Lihat Semua',
    ), $atts, 'layanan_kategori');

    ob_start();
    layanan_css();

    $list_page = $atts['list_page'] ? $atts['list_page'] : get_permalink();
    $terms = get_terms(array('taxonomy' => 'kategori_layanan', 'hide_empty' => false));
    ?>
    <div class="layanan-wrap">
        <div class="lk-grid">
            <div class="lk-header">
                <div class="lk-label"><?php echo esc_html($atts['label']); ?></div>
                <h2><?php echo esc_html($atts['title']); ?></h2>
                <p><?php echo esc_html($atts['desc']); ?></p>
                <a class="lk-more" href="<?php echo esc_url($list_page); ?>"><?php echo esc_html($atts['link_text']); ?> &rarr;</a>
            </div>
            <div class="lk-categories">
                <?php if (!empty($terms) && !is_wp_error($terms)): foreach ($terms as $term):
                    $icon = get_term_meta($term->term_id, 'kl_icon', true);
                    $icon = $icon ? $icon : 'dashicons-admin-generic';
                    $url = add_query_arg('kategori_layanan', $term->slug, $list_page);
                    ?>
                    <a class="lk-cat" href="<?php echo esc_url($url); ?>">
                        <div class="lk-cat-icon"><span class="dashicons <?php echo esc_attr($icon); ?>"></span></div>
                        <div class="lk-cat-text">
                            <h4><?php echo esc_html($term->name); ?></h4>
                            <?php if ($term->description): ?><p><?php echo esc_html($term->description); ?></p><?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; else: ?>
                    <?php if (current_user_can('edit_posts')): ?>
                        <p style="color:#888;">Belum ada Kategori Layanan. Tambahkan lewat menu <strong>Layanan &rarr; Kategori Layanan</strong> di wp-admin.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('layanan_kategori', 'layanan_kategori_shortcode_render');

/* =========================================================================
   20. SHORTCODE [layanan_list]
   Dua mode otomatis tergantung URL:
   - Tanpa parameter apapun / ?kategori_layanan=slug -> tampil GRID daftar layanan
   - ?layanan=slug-nya -> tampil DETAIL 1 layanan (Alur, Syarat, Tarif, Kontak)
   Tempel shortcode ini di halaman "Semua Layanan" yang di-link dari [layanan_kategori].
   ========================================================================= */
function layanan_list_shortcode_render() {
    ob_start();
    layanan_css();

    $layanan_slug = isset($_GET['layanan']) ? sanitize_text_field($_GET['layanan']) : '';

    if ($layanan_slug) {
        // ---------- MODE DETAIL ----------
        $post = get_page_by_path($layanan_slug, OBJECT, 'layanan');
        if (!$post) {
            echo '<div class="layanan-wrap"><p>Layanan tidak ditemukan.</p></div>';
            return ob_get_clean();
        }
        $post_id  = $post->ID;
        $deskripsi = get_post_meta($post_id, '_layanan_deskripsi', true);
        $alur_raw  = get_post_meta($post_id, '_layanan_alur', true);
        $syarat_raw= get_post_meta($post_id, '_layanan_syarat', true);
        $tarif     = get_post_meta($post_id, '_layanan_tarif', true);
        $tarif     = $tarif ? $tarif : 'GRATIS';
        $pdf_id    = get_post_meta($post_id, '_layanan_pdf_id', true);
        $pdf_url   = ($pdf_id && get_attached_file($pdf_id)) ? wp_get_attachment_url($pdf_id) : '';

        $alur   = array_filter(array_map('trim', explode("\n", $alur_raw)));
        $syarat = array_filter(array_map('trim', explode("\n", $syarat_raw)));

        $hotline = layanan_info_get('hotline');
        $alamat  = layanan_info_get('alamat');
        $telepon = layanan_info_get('telepon');
        $email   = layanan_info_get('email');
        $gmaps   = layanan_info_get('gmaps');
        $jam1    = layanan_info_get('jam1', '07.30 - 15.30 WIB');
        $jam2    = layanan_info_get('jam2', '07.30 - 15.00 WIB');
        $jam3    = layanan_info_get('jam3', 'Tutup');

        $back_url = remove_query_arg('layanan');
        ?>
        <div class="layanan-wrap">
            <a class="ll-back" href="<?php echo esc_url($back_url); ?>">&larr; Kembali ke Semua Layanan</a>
            <h2 style="font-size:26px;font-weight:800;margin:0 0 8px;color:#111827;"><?php echo esc_html(get_the_title($post_id)); ?></h2>
            <?php if ($deskripsi): ?><p style="color:#6b7280;margin:0 0 30px;max-width:700px;"><?php echo esc_html($deskripsi); ?></p><?php endif; ?>

            <?php if ($hotline): ?>
            <div class="ld-hotline">
                <div class="ld-hotline-left">
                    <div class="ld-hotline-icon"><span class="dashicons dashicons-phone"></span></div>
                    <div>
                        <div class="ld-hotline-label">Kontak Hotline</div>
                        <div class="ld-hotline-value"><?php echo esc_html($hotline); ?></div>
                    </div>
                </div>
                <a class="ld-hotline-btn" href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>">&#9742; Hubungi Sekarang</a>
            </div>
            <?php endif; ?>

            <?php if (!empty($alur)): ?>
            <div class="ld-section">
                <div class="ld-section-title"><span class="ld-icon-box dashicons dashicons-list-view"></span> Alur atau Prosedur Penggunaan</div>
                <?php foreach ($alur as $i => $step): ?>
                    <div class="ld-alur-row">
                        <div>
                            <div class="ld-alur-num"><?php echo $i + 1; ?></div>
                            <div class="ld-alur-line"></div>
                        </div>
                        <div class="ld-alur-box"><?php echo esc_html($step); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($syarat)): ?>
            <div class="ld-section">
                <div class="ld-section-title"><span class="ld-icon-box dashicons dashicons-media-document"></span> Syarat dan Ketentuan Layanan</div>
                <div class="ld-syarat-box">
                    <div class="ld-syarat-note">Pastikan semua dokumen berikut telah disiapkan sebelum datang ke kantor</div>
                    <?php foreach ($syarat as $i => $item): ?>
                        <div class="ld-syarat-item">
                            <div class="ld-syarat-num"><?php echo $i + 1; ?></div>
                            <div><?php echo esc_html($item); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($pdf_url): ?>
            <div class="ld-pdf-box">
                <div class="ld-pdf-left">
                    <div class="ld-pdf-icon"><span class="dashicons dashicons-media-document"></span></div>
                    <div>
                        <div class="ld-pdf-title">SOP / Dokumen Panduan</div>
                        <div class="ld-pdf-sub">File PDF resmi untuk layanan ini</div>
                    </div>
                </div>
                <a class="ld-pdf-btn" href="<?php echo esc_url($pdf_url); ?>" target="_blank">&#8681; Download SOP</a>
            </div>
            <?php endif; ?>

            <div class="ld-two-col">
                <div class="ld-box">
                    <div class="ld-box-header jam"><span class="dashicons dashicons-clock"></span> JAM OPERASIONAL</div>
                    <div class="ld-jam-row"><span>Senin - Kamis</span><strong><?php echo esc_html($jam1); ?></strong></div>
                    <div class="ld-jam-row"><span>Jumat</span><strong><?php echo esc_html($jam2); ?></strong></div>
                    <div class="ld-jam-row"><span>Sabtu - Minggu</span><strong class="tutup"><?php echo esc_html($jam3); ?></strong></div>
                </div>
                <div class="ld-box">
                    <div class="ld-box-header tarif"><span class="dashicons dashicons-tag"></span> TARIF LAYANAN</div>
                    <div class="ld-tarif-value">
                        <div class="angka"><?php echo esc_html($tarif); ?></div>
                        <?php if (strtoupper($tarif) === 'GRATIS'): ?><div class="ket">Rp 0 - tidak dipungut biaya</div><?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($alamat || $telepon || $email || $gmaps): ?>
            <div class="ld-info-list">
                <?php if ($alamat): ?><div class="ld-info-row"><span class="dashicons dashicons-location ld-info-icon"></span><span class="ld-info-label">Alamat</span><span><?php echo esc_html($alamat); ?></span></div><?php endif; ?>
                <?php if ($telepon): ?><div class="ld-info-row"><span class="dashicons dashicons-phone ld-info-icon"></span><span class="ld-info-label">Telepon</span><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $telepon)); ?>"><?php echo esc_html($telepon); ?></a></div><?php endif; ?>
                <?php if ($email): ?><div class="ld-info-row"><span class="dashicons dashicons-email ld-info-icon"></span><span class="ld-info-label">Email</span><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></div><?php endif; ?>
                <?php if ($gmaps): ?><div class="ld-info-row"><span class="dashicons dashicons-external ld-info-icon"></span><span class="ld-info-label">Lokasi</span><a href="<?php echo esc_url($gmaps); ?>" target="_blank">Lihat di Google Maps</a></div><?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    // ---------- MODE LIST ----------
    $filter_kategori = isset($_GET['kategori_layanan']) ? sanitize_text_field($_GET['kategori_layanan']) : '';
    $args = array(
        'post_type'      => 'layanan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    );
    if ($filter_kategori) {
        $args['tax_query'] = array(array('taxonomy' => 'kategori_layanan', 'field' => 'slug', 'terms' => $filter_kategori));
    }
    $query = new WP_Query($args);
    $current_url = strtok(esc_url_raw($_SERVER['REQUEST_URI']), '?');
    ?>
    <div class="layanan-wrap">
        <h2 style="font-size:26px;font-weight:800;margin:0 0 20px;color:#111827;">Semua Layanan</h2>
        <?php if ($filter_kategori): ?>
            <a class="ll-back" href="<?php echo esc_url($current_url); ?>">&larr; Lihat semua kategori</a>
        <?php endif; ?>

        <div class="ll-grid">
            <?php if ($query->have_posts()): while ($query->have_posts()): $query->the_post();
                $deskripsi = get_post_meta(get_the_ID(), '_layanan_deskripsi', true);
                $detail_url = add_query_arg('layanan', get_post_field('post_name', get_the_ID()), $current_url);
                ?>
                <a class="ll-card" href="<?php echo esc_url($detail_url); ?>">
                    <h4><?php echo esc_html(get_the_title()); ?></h4>
                    <?php if ($deskripsi): ?><p><?php echo esc_html($deskripsi); ?></p><?php endif; ?>
                </a>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p style="color:#888;">Belum ada layanan pada kategori ini.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('layanan_list', 'layanan_list_shortcode_render');

/* =========================================================================
   21. TAXONOMY "Kategori Informasi" (dengan ikon)
   Sama persis konsepnya dengan Kategori Layanan, tapi buat 7 kategori
   Informasi Publik (Ekonomi, Kesehatan, Pendidikan, Pemerintahan,
   Infrastruktur, Sosial, Teknologi).
   ========================================================================= */
function ki_register_taxonomy() {
    register_taxonomy('kategori_informasi', 'informasi', array(
        'label'             => 'Kategori Informasi',
        'labels'            => array(
            'name'          => 'Kategori Informasi',
            'singular_name' => 'Kategori Informasi',
            'add_new_item'  => 'Tambah Kategori Informasi',
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => false,
        'query_var'         => true,
    ));
}
add_action('init', 'ki_register_taxonomy');

function ki_add_icon_field() {
    ?>
    <div class="form-field">
        <label for="ki_icon">Ikon (nama Dashicon)</label>
        <input type="text" name="ki_icon" id="ki_icon" value="" placeholder="Contoh: dashicons-chart-line">
        <p>Lihat daftar nama ikon di <a href="https://developer.wordpress.org/resource/dashicons/" target="_blank">developer.wordpress.org/resource/dashicons</a>.</p>
    </div>
    <?php
}
add_action('kategori_informasi_add_form_fields', 'ki_add_icon_field');

function ki_edit_icon_field($term) {
    $icon = get_term_meta($term->term_id, 'ki_icon', true);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="ki_icon">Ikon (nama Dashicon)</label></th>
        <td>
            <input type="text" name="ki_icon" id="ki_icon" value="<?php echo esc_attr($icon); ?>" placeholder="Contoh: dashicons-chart-line">
            <p class="description">Lihat daftar nama ikon di <a href="https://developer.wordpress.org/resource/dashicons/" target="_blank">developer.wordpress.org/resource/dashicons</a>.</p>
        </td>
    </tr>
    <?php
}
add_action('kategori_informasi_edit_form_fields', 'ki_edit_icon_field');

function ki_save_icon_field($term_id) {
    if (isset($_POST['ki_icon'])) {
        update_term_meta($term_id, 'ki_icon', sanitize_text_field($_POST['ki_icon']));
    }
}
add_action('created_kategori_informasi', 'ki_save_icon_field');
add_action('edited_kategori_informasi', 'ki_save_icon_field');

/* =========================================================================
   22. CUSTOM POST TYPE "Informasi"
   Satu artikel = satu informasi (misal "Perkembangan UMKM Triwulan
   Ini"). Pakai editor klasik bawaan WordPress (bukan Gutenberg) untuk
   isi lengkap artikel, supaya tetap aman dari isu blokir WAF seperti
   yang pernah kita alami. Featured Image jadi gambar sampul.
   ========================================================================= */
function informasi_register_cpt() {
    register_post_type('informasi', array(
        'labels' => array(
            'name'               => 'Informasi',
            'singular_name'      => 'Informasi',
            'add_new'            => 'Tambah Informasi',
            'add_new_item'       => 'Tambah Informasi Baru',
            'edit_item'          => 'Edit Informasi',
            'all_items'          => 'Semua Informasi',
            'search_items'       => 'Cari Informasi',
            'not_found'          => 'Belum ada informasi.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-megaphone',
        'menu_position'       => 23,
        'supports'            => array('title', 'editor', 'excerpt', 'thumbnail'),
        'show_in_rest'        => false, // editor klasik, hindari isu blokir REST API
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'informasi_register_cpt');

function informasi_theme_support() {
    add_theme_support('post-thumbnails', array('informasi'));
}
add_action('after_setup_theme', 'informasi_theme_support');

/* =========================================================================
   23. CSS untuk section Informasi (pakai gaya biru yang sama dgn Layanan)
   ========================================================================= */
function informasi_css() {
    layanan_css(); // reuse semua class .lk-*, .ll-* yang sudah ada (termasuk enqueue dashicons)
    ?>
    <style>
      .ik-card-thumb { width:100%; height:150px; border-radius:10px 10px 0 0; background-size:cover; background-position:center; background-color:#e5e7eb; margin:-20px -20px 14px; width:calc(100% + 40px); }
      .ik-meta { font-size:12px; color:#9ca3af; margin-bottom:6px; }
      .ik-badge { display:inline-block; background:#eaf3ee; color:#1f7a4d; font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; margin-bottom:10px; }
      .ik-detail-thumb { width:100%; max-height:380px; object-fit:cover; border-radius:14px; margin-bottom:24px; }
      .ik-detail-meta { font-size:13px; color:#9ca3af; margin-bottom:20px; }
      .ik-content { font-size:15px; line-height:1.8; color:#1f2937; max-width:800px; }
      .ik-content p { margin:0 0 16px; }
      .ik-content img { max-width:100%; height:auto; border-radius:8px; }
    </style>
    <?php
}

/* =========================================================================
   24. SHORTCODE [informasi_kategori]
   Header biru "Semua Informasi" + grid 7 kategori (gambar 5).
   Bisa ditaruh di halaman Informasi maupun di bagian bawah Home
   (dua-duanya boleh, ini shortcode yang sama).

   Cara pakai:
   [informasi_kategori list_page="/semua-informasi" label="Informasi Publik" title="Semua Informasi" desc="Akses informasi publik..." link_text="Lihat Semua"]
   ========================================================================= */
function informasi_kategori_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'list_page' => '',
        'label'     => 'Informasi Publik',
        'title'     => 'Semua Informasi',
        'desc'      => 'Akses informasi publik kecamatan, mulai dari ekonomi, kesehatan, pendidikan, hingga infrastruktur.',
        'link_text' => 'Lihat Semua',
    ), $atts, 'informasi_kategori');

    ob_start();
    informasi_css();

    $list_page = $atts['list_page'] ? $atts['list_page'] : get_permalink();
    $terms = get_terms(array('taxonomy' => 'kategori_informasi', 'hide_empty' => false));
    ?>
    <div class="layanan-wrap">
        <div class="lk-grid">
            <div class="lk-header">
                <div class="lk-label"><?php echo esc_html($atts['label']); ?></div>
                <h2><?php echo esc_html($atts['title']); ?></h2>
                <p><?php echo esc_html($atts['desc']); ?></p>
                <a class="lk-more" href="<?php echo esc_url($list_page); ?>"><?php echo esc_html($atts['link_text']); ?> &rarr;</a>
            </div>
            <div class="lk-categories">
                <?php if (!empty($terms) && !is_wp_error($terms)): foreach ($terms as $term):
                    $icon = get_term_meta($term->term_id, 'ki_icon', true);
                    $icon = $icon ? $icon : 'dashicons-admin-generic';
                    $url = add_query_arg('kategori_informasi', $term->slug, $list_page);
                    ?>
                    <a class="lk-cat" href="<?php echo esc_url($url); ?>">
                        <div class="lk-cat-icon"><span class="dashicons <?php echo esc_attr($icon); ?>"></span></div>
                        <div class="lk-cat-text">
                            <h4><?php echo esc_html($term->name); ?></h4>
                            <?php if ($term->description): ?><p><?php echo esc_html($term->description); ?></p><?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; else: ?>
                    <?php if (current_user_can('edit_posts')): ?>
                        <p style="color:#888;">Belum ada Kategori Informasi. Tambahkan lewat menu <strong>Informasi &rarr; Kategori Informasi</strong> di wp-admin.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('informasi_kategori', 'informasi_kategori_shortcode_render');

/* =========================================================================
   25. SHORTCODE [informasi_list]
   Sama seperti [layanan_list]: otomatis ganti mode tergantung URL.
   - Tanpa parameter / ?kategori_informasi=slug -> GRID daftar artikel
   - ?informasi=slug-artikel -> DETAIL 1 artikel penuh
   ========================================================================= */
function informasi_list_shortcode_render() {
    ob_start();
    informasi_css();

    $info_slug = isset($_GET['informasi']) ? sanitize_text_field($_GET['informasi']) : '';

    if ($info_slug) {
        // ---------- MODE DETAIL ----------
        $post = get_page_by_path($info_slug, OBJECT, 'informasi');
        if (!$post) {
            echo '<div class="layanan-wrap"><p>Informasi tidak ditemukan.</p></div>';
            return ob_get_clean();
        }
        $post_id = $post->ID;
        $terms   = get_the_terms($post_id, 'kategori_informasi');
        $kategori_nama = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
        $thumb = has_post_thumbnail($post_id) ? get_the_post_thumbnail_url($post_id, 'large') : '';
        $back_url = remove_query_arg('informasi');
        ?>
        <div class="layanan-wrap">
            <a class="ll-back" href="<?php echo esc_url($back_url); ?>">&larr; Kembali ke Semua Informasi</a>

            <?php if ($kategori_nama): ?><div class="ik-badge"><?php echo esc_html($kategori_nama); ?></div><?php endif; ?>
            <h2 style="font-size:28px;font-weight:800;margin:0 0 10px;color:#111827;"><?php echo esc_html(get_the_title($post_id)); ?></h2>
            <div class="ik-detail-meta"><?php echo esc_html(get_the_date('j F Y', $post_id)); ?></div>

            <?php if ($thumb): ?><img class="ik-detail-thumb" src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($post_id)); ?>"><?php endif; ?>

            <div class="ik-content">
                <?php echo apply_filters('the_content', $post->post_content); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    // ---------- MODE LIST ----------
    $filter_kategori = isset($_GET['kategori_informasi']) ? sanitize_text_field($_GET['kategori_informasi']) : '';
    $args = array(
        'post_type'      => 'informasi',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    if ($filter_kategori) {
        $args['tax_query'] = array(array('taxonomy' => 'kategori_informasi', 'field' => 'slug', 'terms' => $filter_kategori));
    }
    $query = new WP_Query($args);
    $current_url = strtok(esc_url_raw($_SERVER['REQUEST_URI']), '?');
    ?>
    <div class="layanan-wrap">
        <h2 style="font-size:26px;font-weight:800;margin:0 0 20px;color:#111827;">Semua Informasi</h2>
        <?php if ($filter_kategori): ?>
            <a class="ll-back" href="<?php echo esc_url($current_url); ?>">&larr; Lihat semua kategori</a>
        <?php endif; ?>

        <div class="ll-grid">
            <?php if ($query->have_posts()): while ($query->have_posts()): $query->the_post();
                $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'medium') : '';
                $detail_url = add_query_arg('informasi', get_post_field('post_name', get_the_ID()), $current_url);
                $excerpt = get_the_excerpt();
                ?>
                <a class="ll-card" href="<?php echo esc_url($detail_url); ?>">
                    <?php if ($thumb): ?><div class="ik-card-thumb" style="background-image:url('<?php echo esc_url($thumb); ?>');"></div><?php endif; ?>
                    <div class="ik-meta"><?php echo esc_html(get_the_date('j F Y')); ?></div>
                    <h4><?php echo esc_html(get_the_title()); ?></h4>
                    <?php if ($excerpt): ?><p><?php echo esc_html(wp_trim_words($excerpt, 18)); ?></p><?php endif; ?>
                </a>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p style="color:#888;">Belum ada informasi pada kategori ini.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('informasi_list', 'informasi_list_shortcode_render');

/* =========================================================================
   26. CUSTOM POST TYPE "Tautan Terkait"
   Daftar link website pemerintah pusat/instansi lain. Admin CRUD:
   Nama instansi (Judul), Logo (Featured Image), Link URL tujuan.
   Urutan tampil diatur lewat kotak "Urutan" (page-attributes).
   ========================================================================= */
function tautan_register_cpt() {
    register_post_type('tautan_terkait', array(
        'labels' => array(
            'name'               => 'Tautan Terkait',
            'singular_name'      => 'Tautan',
            'add_new'            => 'Tambah Tautan',
            'add_new_item'       => 'Tambah Tautan Baru',
            'edit_item'          => 'Edit Tautan',
            'all_items'          => 'Semua Tautan',
            'search_items'       => 'Cari Tautan',
            'not_found'          => 'Belum ada tautan.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-admin-links',
        'menu_position'       => 24,
        'supports'            => array('title', 'thumbnail', 'page-attributes'),
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'tautan_register_cpt');

function tautan_theme_support() {
    add_theme_support('post-thumbnails', array('tautan_terkait'));
}
add_action('after_setup_theme', 'tautan_theme_support');

function tautan_add_meta_box() {
    add_meta_box('tautan_detail', 'Link Tujuan', 'tautan_meta_box_html', 'tautan_terkait', 'normal', 'high');
}
add_action('add_meta_boxes', 'tautan_add_meta_box');

function tautan_meta_box_html($post) {
    wp_nonce_field('tautan_save_meta', 'tautan_meta_nonce');
    $url  = get_post_meta($post->ID, '_tautan_url', true);
    $grup = get_post_meta($post->ID, '_tautan_grup', true);
    ?>
    <p>
        <label><strong>Grup / Kategori Tautan</strong></label><br>
        <input type="text" name="tautan_grup" value="<?php echo esc_attr($grup); ?>" style="width:100%;max-width:500px;" placeholder="Contoh: Website OPD / Layanan Administrasi Pemerintah / Layanan Publik">
        <br><span style="color:#777;font-size:12px;">Isi persis sama untuk tautan yang mau digabung dalam grup yang sama (perhatikan huruf besar/kecil harus sama).</span>
    </p>
    <p>
        <label><strong>Link URL Tujuan</strong></label><br>
        <input type="url" name="tautan_url" value="<?php echo esc_attr($url); ?>" style="width:100%;max-width:500px;" placeholder="https://www.kemendagri.go.id">
    </p>
    <p style="color:#777;">
        Nama instansi diisi di kotak <strong>Judul</strong> paling atas.
        Logo diatur lewat kotak <strong>Featured Image</strong> di sisi kanan.
        Urutan tampil diatur lewat kotak <strong>Urutan (Order)</strong> di sisi kanan (urutan ini juga menentukan urutan grup muncul).
    </p>
    <?php
}

function tautan_save_meta($post_id) {
    if (!isset($_POST['tautan_meta_nonce']) || !wp_verify_nonce($_POST['tautan_meta_nonce'], 'tautan_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['tautan_url'])) {
        update_post_meta($post_id, '_tautan_url', esc_url_raw($_POST['tautan_url']));
    }
    if (isset($_POST['tautan_grup'])) {
        update_post_meta($post_id, '_tautan_grup', sanitize_text_field($_POST['tautan_grup']));
    }
}
add_action('save_post_tautan_terkait', 'tautan_save_meta');

/* =========================================================================
   27. SHORTCODE [tautan_terkait]
   Grid kartu logo instansi, diklik buka website tujuan di tab baru.
   Otomatis dikelompokkan per "Grup" (misal: Website OPD, Layanan
   Administrasi Pemerintah, Layanan Publik), masing-masing dikasih
   judul pembatas biar jelas terpisah.

   Cara pakai:
   [tautan_terkait title="Tautan Terkait" desc="Kunjungi website resmi instansi pemerintah pusat terkait"]
   ========================================================================= */
function tautan_css() {
    wp_enqueue_style('dashicons');
    ?>
    <style>
      .tt-wrap { max-width:100%; width:100%; margin:40px auto; font-family:Arial,Helvetica,sans-serif; box-sizing:border-box; padding:0 20px; }
      .tt-title { text-align:center; font-size:26px; font-weight:800; color:#111827; margin:0 0 8px; }
      .tt-desc { text-align:center; color:#6b7280; font-size:14px; margin:0 0 32px; max-width:600px; margin-left:auto; margin-right:auto; }

      .tt-group { margin-bottom:44px; }
      .tt-group-bar {
        background:linear-gradient(135deg,#123c24,#1f7a4d);
        border-radius:12px;
        padding:16px 24px;
        text-align:center;
        margin-bottom:22px;
      }
      .tt-group-bar h3 {
        margin:0; color:#ffd54a; font-size:18px; font-weight:800;
        letter-spacing:1px; text-transform:uppercase;
        text-shadow:0 1px 3px rgba(0,0,0,0.3);
      }

      .tt-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:18px; }
      .tt-card {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        gap:12px; text-align:center; text-decoration:none; color:inherit;
        border:1px solid #e5e7eb; border-radius:14px; padding:24px 16px;
        background:#fff; transition:box-shadow 0.2s, transform 0.2s, border-color 0.2s;
      }
      .tt-card:hover { box-shadow:0 8px 24px rgba(15,47,110,0.12); transform:translateY(-3px); border-color:#c8e9d3; }
      .tt-logo-box { width:72px; height:72px; border-radius:50%; background:#f3f6fb; display:flex; align-items:center; justify-content:center; overflow:hidden; }
      .tt-logo-box img { width:100%; height:100%; object-fit:contain; padding:10px; box-sizing:border-box; }
      .tt-logo-box .dashicons { color:#9ca3af; font-size:28px; }
      .tt-card-name { font-size:13px; font-weight:700; color:#111827; line-height:1.4; }
      .tt-card-visit { font-size:11px; color:#1f7a4d; font-weight:600; }

      @media (max-width:700px) {
        .tt-grid { grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); }
        .tt-logo-box { width:56px; height:56px; }
        .tt-group-bar h3 { font-size:15px; }
      }
    </style>
    <?php
}

function tautan_terkait_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'title' => 'Tautan Terkait',
        'desc'  => 'Kunjungi website resmi instansi pemerintah pusat terkait.',
    ), $atts, 'tautan_terkait');

    ob_start();
    tautan_css();

    $query = new WP_Query(array(
        'post_type'      => 'tautan_terkait',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    ));

    // Kelompokkan hasil query berdasarkan field "Grup", sambil menjaga
    // urutan kemunculan grup pertama kali (bukan alfabetis acak).
    $groups = array(); // grup_name => array of post objects
    if ($query->have_posts()) {
        while ($query->have_posts()) { $query->the_post();
            $grup = get_post_meta(get_the_ID(), '_tautan_grup', true);
            $grup = $grup ? $grup : '';
            if (!isset($groups[$grup])) { $groups[$grup] = array(); }
            $groups[$grup][] = get_the_ID();
        }
        wp_reset_postdata();
    }
    ?>
    <div class="tt-wrap">
        <div class="tt-title"><?php echo esc_html($atts['title']); ?></div>
        <?php if ($atts['desc']): ?><div class="tt-desc"><?php echo esc_html($atts['desc']); ?></div><?php endif; ?>

        <?php if (!empty($groups)): ?>
            <?php foreach ($groups as $grup_name => $post_ids): ?>
                <div class="tt-group">
                    <?php if ($grup_name): ?>
                        <div class="tt-group-bar"><h3><?php echo esc_html($grup_name); ?></h3></div>
                    <?php endif; ?>
                    <div class="tt-grid">
                        <?php foreach ($post_ids as $pid):
                            $url  = get_post_meta($pid, '_tautan_url', true);
                            $logo = has_post_thumbnail($pid) ? get_the_post_thumbnail_url($pid, 'medium') : '';
                            ?>
                            <a class="tt-card" href="<?php echo esc_url($url ?: '#'); ?>" target="_blank" rel="noopener noreferrer">
                                <div class="tt-logo-box">
                                    <?php if ($logo): ?>
                                        <img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_the_title($pid)); ?>">
                                    <?php else: ?>
                                        <span class="dashicons dashicons-admin-site-alt3"></span>
                                    <?php endif; ?>
                                </div>
                                <div class="tt-card-name"><?php echo esc_html(get_the_title($pid)); ?></div>
                                <div class="tt-card-visit">Kunjungi &rarr;</div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <?php if (current_user_can('edit_posts')): ?>
                <p style="text-align:center;color:#888;">Belum ada tautan. Tambahkan lewat menu <strong>Tautan Terkait &rarr; Tambah Tautan</strong> di wp-admin.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('tautan_terkait', 'tautan_terkait_shortcode_render');

/* =========================================================================
   28. HALAMAN "TAMBAH MASSAL" untuk Tautan Terkait
   Biar admin nggak perlu klik Tambah Tautan satu-satu. Format:
   Nama Instansi | URL Website | Grup | URL Logo (opsional)
   Satu baris = satu tautan. Disimpan lewat form POST biasa ke
   admin-post.php (BUKAN REST API), jadi aman dari isu blokir WAF.
   ========================================================================= */
function tautan_bulk_add_menu() {
    add_submenu_page(
        'edit.php?post_type=tautan_terkait',
        'Tambah Massal',
        'Tambah Massal',
        'edit_posts',
        'tautan-bulk-add',
        'tautan_bulk_add_page_html'
    );
}
add_action('admin_menu', 'tautan_bulk_add_menu');

function tautan_bulk_add_page_html() {
    if (!current_user_can('edit_posts')) return;
    $uid = get_current_user_id();
    $result = get_transient('tautan_bulk_result_' . $uid);
    delete_transient('tautan_bulk_result_' . $uid);
    ?>
    <div class="wrap">
        <h1>Tambah Tautan Secara Massal</h1>
        <?php if ($result): ?><div class="notice notice-success"><p><?php echo esc_html($result); ?></p></div><?php endif; ?>

        <p>Isi <strong>satu tautan per baris</strong>, tiap bagian dipisah tanda <code>|</code>, dengan format:</p>
        <p><code>Nama Instansi | URL Website | Grup | URL Logo (opsional)</code></p>
        <p>Contoh (boleh langsung copy-paste, ganti isinya sesuai kebutuhan):</p>
        <pre style="background:#f6f7f7;padding:12px;border:1px solid #ddd;max-width:800px;overflow-x:auto;">Kementerian Dalam Negeri | https://www.kemendagri.go.id | Website OPD | https://contoh.com/logo-kemendagri.png
Dinas Lingkungan Hidup | https://dlh.demakkab.go.id | Website OPD
SIDIA | https://sidia.demakkab.go.id | Layanan Administrasi Pemerintah
SP4N LAPOR | https://www.lapor.go.id | Layanan Publik</pre>
        <p style="color:#777;">
            Kolom <strong>URL Logo</strong> boleh dikosongkan — tautannya tetap dibuat, tinggal tambah Featured Image manual belakangan lewat Edit.
            Kalau Grup dikosongkan, tautan tidak akan masuk grup mana pun (tampil terpisah tanpa judul pembatas).
        </p>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="tautan_bulk_save">
            <?php wp_nonce_field('tautan_bulk_save_nonce', 'tautan_bulk_nonce'); ?>
            <textarea name="bulk_data" rows="14" style="width:100%;max-width:850px;font-family:monospace;font-size:13px;" placeholder="Nama Instansi | https://link-website.go.id | Grup | https://link-logo.png"></textarea>
            <?php submit_button('Proses & Tambahkan Semua'); ?>
        </form>
    </div>
    <?php
}

function tautan_bulk_save_handler() {
    if (!isset($_POST['tautan_bulk_nonce']) || !wp_verify_nonce($_POST['tautan_bulk_nonce'], 'tautan_bulk_save_nonce')) {
        wp_die('Nonce tidak valid.');
    }
    if (!current_user_can('edit_posts')) wp_die('Tidak diizinkan.');

    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $raw_lines = explode("\n", wp_unslash($_POST['bulk_data'] ?? ''));
    $count = 0;
    $skipped = 0;

    foreach ($raw_lines as $line) {
        $line = trim($line);
        if ($line === '') continue;

        $parts    = array_map('trim', explode('|', $line));
        $nama     = isset($parts[0]) ? sanitize_text_field($parts[0]) : '';
        $url      = isset($parts[1]) ? esc_url_raw($parts[1]) : '';
        $grup     = isset($parts[2]) ? sanitize_text_field($parts[2]) : '';
        $logo_url = isset($parts[3]) ? esc_url_raw($parts[3]) : '';

        if (!$nama) { $skipped++; continue; }

        $post_id = wp_insert_post(array(
            'post_title'  => $nama,
            'post_type'   => 'tautan_terkait',
            'post_status' => 'publish',
        ));

        if (!$post_id || is_wp_error($post_id)) { $skipped++; continue; }

        if ($url)  update_post_meta($post_id, '_tautan_url', $url);
        if ($grup) update_post_meta($post_id, '_tautan_grup', $grup);

        if ($logo_url) {
            $attachment_id = media_sideload_image($logo_url, $post_id, $nama, 'id');
            if (!is_wp_error($attachment_id)) {
                set_post_thumbnail($post_id, $attachment_id);
            }
        }

        $count++;
    }

    $uid = get_current_user_id();
    $msg = $count . ' tautan berhasil ditambahkan.';
    if ($skipped > 0) { $msg .= ' (' . $skipped . ' baris dilewati karena format tidak lengkap.)'; }
    set_transient('tautan_bulk_result_' . $uid, $msg, 30);

    wp_redirect(admin_url('edit.php?post_type=tautan_terkait&page=tautan-bulk-add'));
    exit;
}
add_action('admin_post_tautan_bulk_save', 'tautan_bulk_save_handler');

/* =========================================================================
   29. BERITA KEBONAGUNG - Gabungan Informasi + Dokumentasi Agenda
   Tidak ada CRUD baru di sini - datanya DIAMBIL OTOMATIS dari 2 fitur
   yang sudah ada:
   - Post type "informasi" (artikel)
   - Post type "agenda_kegiatan" YANG PUNYA FOTO (dianggap "Dokumentasi")
   Keduanya digabung jadi satu daftar, diurutkan dari yang terbaru.
   ========================================================================= */

/* Ambil semua item berita (gabungan), diurutkan terbaru dulu.
   $limit = -1 artinya ambil semua. */
function berita_get_combined_items($limit = -1) {
    $items = array();

    // --- Ambil dari Informasi ---
    $info_query = new WP_Query(array(
        'post_type'      => 'informasi',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ));
    if ($info_query->have_posts()) {
        while ($info_query->have_posts()) { $info_query->the_post();
            $terms = get_the_terms(get_the_ID(), 'kategori_informasi');
            $kategori = ($terms && !is_wp_error($terms)) ? $terms[0]->name : 'Informasi';
            $items[] = array(
                'type'     => 'informasi',
                'id'       => get_the_ID(),
                'slug'     => get_post_field('post_name', get_the_ID()),
                'title'    => get_the_title(),
                'kategori' => $kategori,
                'date_ts'  => get_the_date('U'),
                'date_fmt' => get_the_date('j M Y'),
                'thumb'    => has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'medium_large') : '',
                'excerpt'  => wp_trim_words(get_the_excerpt(), 20),
            );
        }
        wp_reset_postdata();
    }

    // --- Ambil dari Dokumentasi Agenda (agenda yang punya foto) ---
    $agenda_query = new WP_Query(array(
        'post_type'      => 'agenda_kegiatan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(array('key' => '_agenda_foto_ids', 'compare' => 'EXISTS')),
    ));
    if ($agenda_query->have_posts()) {
        while ($agenda_query->have_posts()) { $agenda_query->the_post();
            $foto_ids = get_post_meta(get_the_ID(), '_agenda_foto_ids', true);
            if (empty($foto_ids) || !is_array($foto_ids)) continue;
            $tempat_lokasi = get_post_meta(get_the_ID(), '_agenda_tempat', true);
            $keterangan = get_post_meta(get_the_ID(), '_agenda_keterangan', true);
            $tgl_raw = get_post_meta(get_the_ID(), '_agenda_tanggal', true);
            $ts = $tgl_raw ? strtotime($tgl_raw) : get_the_date('U');
            $cover = wp_get_attachment_image_src($foto_ids[0], 'medium_large');
            $excerpt = $keterangan ? wp_trim_words($keterangan, 20) : ($tempat_lokasi ? ('Lokasi: ' . $tempat_lokasi) : '');
            $items[] = array(
                'type'     => 'dokumentasi',
                'id'       => get_the_ID(),
                'slug'     => get_the_ID(), // dokumentasi pakai ID langsung, bukan slug
                'title'    => get_the_title(),
                'kategori' => 'Dokumentasi Kegiatan',
                'date_ts'  => $ts,
                'date_fmt' => $tgl_raw ? date_i18n('j M Y', $ts) : get_the_date('j M Y'),
                'thumb'    => $cover ? $cover[0] : '',
                'excerpt'  => $excerpt,
            );
        }
        wp_reset_postdata();
    }

    // Urutkan gabungan berdasarkan tanggal terbaru
    usort($items, function($a, $b) { return $b['date_ts'] <=> $a['date_ts']; });

    if ($limit > 0) {
        $items = array_slice($items, 0, $limit);
    }
    return $items;
}

function berita_item_url($item, $list_page) {
    $kode = $item['type'] . ':' . $item['slug'];
    return add_query_arg('berita', $kode, $list_page);
}

/* =========================================================================
   30. CSS Berita Kebonagung (gaya serif, mengikuti tampilan tema)
   ========================================================================= */
function berita_css() {
    ?>
    <style>
      .bk-wrap { max-width:1200px; width:100%; margin:50px auto; box-sizing:border-box; padding:0 20px; font-family:Georgia,'Times New Roman',serif; color:#1f2937; }
      .bk-title { text-align:center; font-size:42px; font-weight:700; margin:0 0 40px; color:#1f2937; }

      .bk-layout { display:grid; grid-template-columns:1.1fr 1fr; gap:40px; align-items:start; }
      .bk-featured { display:block; text-decoration:none; color:inherit; }
      .bk-featured img { width:100%; height:420px; object-fit:cover; border-radius:6px; margin-bottom:16px; }
      .bk-featured .bk-meta { font-family:Arial,sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#4b7a4f; font-weight:700; margin-bottom:8px; }
      .bk-featured .bk-meta .tgl { color:#9ca3af; font-weight:400; text-transform:none; letter-spacing:0; }
      .bk-featured h3 { font-size:28px; margin:0; line-height:1.3; }

      .bk-list-item { display:flex; justify-content:space-between; gap:20px; padding:22px 0; border-top:1px solid #e5e0d5; }
      .bk-list-item:first-child { border-top:none; padding-top:0; }
      .bk-list-text { flex:1; text-decoration:none; color:inherit; }
      .bk-list-text .bk-meta { font-family:Arial,sans-serif; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#4b7a4f; font-weight:700; margin-bottom:6px; }
      .bk-list-text .bk-meta .tgl { color:#9ca3af; font-weight:400; text-transform:none; letter-spacing:0; }
      .bk-list-text h4 { font-size:19px; margin:0 0 8px; line-height:1.3; }
      .bk-list-text p { font-family:Arial,sans-serif; font-size:13px; color:#6b7280; margin:0; line-height:1.5; }
      .bk-list-thumb { flex:0 0 110px; width:110px; height:80px; border-radius:6px; overflow:hidden; background:#eee; }
      .bk-list-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
      a.bk-list-link { text-decoration:none; color:inherit; display:flex; gap:20px; width:100%; }

      .bk-more-wrap { text-align:center; margin-top:40px; }
      .bk-more-btn { font-family:Arial,sans-serif; display:inline-block; background:#1f2937; color:#fff; padding:12px 30px; border-radius:6px; text-decoration:none; font-weight:700; font-size:14px; }

      /* Grid untuk halaman "Semua Berita" */
      .bk-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:26px; margin-top:10px; }
      .bk-grid-card { text-decoration:none; color:inherit; display:block; }
      .bk-grid-card img { width:100%; height:160px; object-fit:cover; border-radius:6px; margin-bottom:12px; background:#eee; }
      .bk-back { font-family:Arial,sans-serif; display:inline-block; margin-bottom:24px; color:#4b7a4f; text-decoration:none; font-weight:700; font-size:14px; }

      .bk-detail-meta { font-family:Arial,sans-serif; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:#4b7a4f; font-weight:700; margin-bottom:10px; }
      .bk-detail-title { font-size:32px; margin:0 0 16px; line-height:1.3; }
      .bk-detail-img { width:100%; max-height:420px; object-fit:cover; border-radius:8px; margin-bottom:24px; }
      .bk-detail-content { font-family:Arial,sans-serif; font-size:15px; line-height:1.8; color:#1f2937; max-width:800px; }
      .bk-doku-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:14px; margin-top:20px; }
      .bk-doku-grid img { width:100%; height:180px; object-fit:cover; border-radius:8px; }

      @media (max-width:800px) {
        .bk-layout { grid-template-columns:1fr; }
        .bk-title { font-size:30px; }
        .bk-featured img { height:260px; }
      }
      @media (max-width:500px) {
        a.bk-list-link { flex-direction:column; }
        .bk-list-thumb { width:100%; flex-basis:auto; height:140px; }
      }
    </style>
    <?php
}

/* =========================================================================
   31. SHORTCODE [berita_kebonagung]
   Widget buat homepage: judul besar + 1 berita unggulan (kiri, besar)
   + daftar beberapa berita lain (kanan, list), tombol "Semua Berita".

   Cara pakai:
   [berita_kebonagung title="Berita Kebonagung" list_page="/semua-berita" limit="4"]
   ========================================================================= */
function berita_kebonagung_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'title'     => 'Berita Kebonagung',
        'list_page' => '',
        'limit'     => 4,
    ), $atts, 'berita_kebonagung');

    ob_start();
    berita_css();

    $list_page = $atts['list_page'] ? $atts['list_page'] : get_permalink();
    $items = berita_get_combined_items((int) $atts['limit']);

    if (empty($items)) {
        if (current_user_can('edit_posts')) {
            return '<p style="text-align:center;color:#888;padding:30px;">Belum ada Informasi atau Dokumentasi Agenda untuk ditampilkan di sini.</p>';
        }
        return '';
    }

    $featured = array_shift($items);
    ?>
    <div class="bk-wrap">
        <div class="bk-title"><?php echo esc_html($atts['title']); ?></div>

        <div class="bk-layout">
            <a class="bk-featured" href="<?php echo esc_url(berita_item_url($featured, $list_page)); ?>">
                <?php if ($featured['thumb']): ?><img src="<?php echo esc_url($featured['thumb']); ?>" alt="<?php echo esc_attr($featured['title']); ?>"><?php endif; ?>
                <div class="bk-meta"><?php echo esc_html(strtoupper($featured['kategori'])); ?> <span class="tgl">&bull; <?php echo esc_html(strtoupper($featured['date_fmt'])); ?></span></div>
                <h3><?php echo esc_html($featured['title']); ?></h3>
            </a>

            <div class="bk-list">
                <?php foreach ($items as $item): ?>
                    <div class="bk-list-item">
                        <a class="bk-list-link" href="<?php echo esc_url(berita_item_url($item, $list_page)); ?>">
                            <div class="bk-list-text">
                                <div class="bk-meta"><?php echo esc_html(strtoupper($item['kategori'])); ?> <span class="tgl">&bull; <?php echo esc_html(strtoupper($item['date_fmt'])); ?></span></div>
                                <h4><?php echo esc_html($item['title']); ?></h4>
                                <?php if ($item['excerpt']): ?><p><?php echo esc_html($item['excerpt']); ?></p><?php endif; ?>
                            </div>
                            <?php if ($item['thumb']): ?>
                                <div class="bk-list-thumb"><img src="<?php echo esc_url($item['thumb']); ?>" alt=""></div>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bk-more-wrap">
            <a class="bk-more-btn" href="<?php echo esc_url($list_page); ?>">Semua Berita &rarr;</a>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('berita_kebonagung', 'berita_kebonagung_shortcode_render');

/* =========================================================================
   32. SHORTCODE [berita_list]
   Tempel di halaman "Semua Berita" (yang di-link dari tombol di atas).
   - Tanpa parameter -> grid semua berita (Informasi + Dokumentasi)
   - ?berita=informasi:slug -> detail artikel Informasi
   - ?berita=dokumentasi:ID -> detail dokumentasi (foto-foto agenda itu)
   ========================================================================= */
function berita_list_shortcode_render() {
    ob_start();
    berita_css();

    $berita_param = isset($_GET['berita']) ? sanitize_text_field($_GET['berita']) : '';
    $back_url = remove_query_arg('berita');

    if ($berita_param && strpos($berita_param, ':') !== false) {
        list($tipe, $kode) = explode(':', $berita_param, 2);

        if ($tipe === 'informasi') {
            // ---------- DETAIL INFORMASI ----------
            $post = get_page_by_path(sanitize_text_field($kode), OBJECT, 'informasi');
            if (!$post) { echo '<div class="bk-wrap"><p>Berita tidak ditemukan.</p></div>'; return ob_get_clean(); }
            $terms = get_the_terms($post->ID, 'kategori_informasi');
            $kategori = ($terms && !is_wp_error($terms)) ? $terms[0]->name : 'Informasi';
            $thumb = has_post_thumbnail($post->ID) ? get_the_post_thumbnail_url($post->ID, 'large') : '';
            ?>
            <div class="bk-wrap">
                <a class="bk-back" href="<?php echo esc_url($back_url); ?>">&larr; Kembali ke Semua Berita</a>
                <div class="bk-detail-meta"><?php echo esc_html(strtoupper($kategori)); ?> &bull; <?php echo esc_html(get_the_date('j F Y', $post->ID)); ?></div>
                <h2 class="bk-detail-title"><?php echo esc_html(get_the_title($post->ID)); ?></h2>
                <?php if ($thumb): ?><img class="bk-detail-img" src="<?php echo esc_url($thumb); ?>" alt=""><?php endif; ?>
                <div class="bk-detail-content"><?php echo apply_filters('the_content', $post->post_content); ?></div>
            </div>
            <?php
            return ob_get_clean();
        }

        if ($tipe === 'dokumentasi') {
            // ---------- DETAIL DOKUMENTASI (foto-foto agenda) ----------
            $agenda_id = intval($kode);
            $agenda_post = get_post($agenda_id);
            if (!$agenda_post || $agenda_post->post_type !== 'agenda_kegiatan') {
                echo '<div class="bk-wrap"><p>Dokumentasi tidak ditemukan.</p></div>'; return ob_get_clean();
            }
            $foto_ids = get_post_meta($agenda_id, '_agenda_foto_ids', true);
            $foto_ids = is_array($foto_ids) ? $foto_ids : array();
            $tempat = get_post_meta($agenda_id, '_agenda_tempat', true);
            $tgl_raw = get_post_meta($agenda_id, '_agenda_tanggal', true);
            $keterangan = get_post_meta($agenda_id, '_agenda_keterangan', true);
            ?>
            <div class="bk-wrap">
                <a class="bk-back" href="<?php echo esc_url($back_url); ?>">&larr; Kembali ke Semua Berita</a>
                <div class="bk-detail-meta">DOKUMENTASI KEGIATAN <?php echo $tgl_raw ? '&bull; ' . esc_html(agenda_format_tanggal_indo($tgl_raw)) : ''; ?></div>
                <h2 class="bk-detail-title"><?php echo esc_html(get_the_title($agenda_id)); ?></h2>
                <?php if ($tempat): ?><p style="font-family:Arial,sans-serif;color:#6b7280;margin:0 0 10px;">Lokasi: <?php echo esc_html($tempat); ?></p><?php endif; ?>
                <?php if ($keterangan): ?><div class="bk-detail-content" style="margin-bottom:24px;"><?php echo nl2br(esc_html($keterangan)); ?></div><?php endif; ?>
                <div class="bk-doku-grid">
                    <?php foreach ($foto_ids as $fid):
                        $full = wp_get_attachment_image_src($fid, 'large');
                        if ($full): ?>
                            <img src="<?php echo esc_url($full[0]); ?>" alt="">
                        <?php endif;
                    endforeach; ?>
                </div>
            </div>
            <?php
            return ob_get_clean();
        }
    }

    // ---------- MODE GRID SEMUA BERITA ----------
    $items = berita_get_combined_items(-1);
    $current_url = strtok(esc_url_raw($_SERVER['REQUEST_URI']), '?');
    ?>
    <div class="bk-wrap">
        <div class="bk-title">Semua Berita</div>
        <?php if (empty($items)): ?>
            <p style="text-align:center;color:#888;">Belum ada berita.</p>
        <?php else: ?>
            <div class="bk-grid">
                <?php foreach ($items as $item): ?>
                    <a class="bk-grid-card" href="<?php echo esc_url(berita_item_url($item, $current_url)); ?>">
                        <?php if ($item['thumb']): ?><img src="<?php echo esc_url($item['thumb']); ?>" alt=""><?php endif; ?>
                        <div class="bk-meta"><?php echo esc_html(strtoupper($item['kategori'])); ?> <span class="tgl">&bull; <?php echo esc_html(strtoupper($item['date_fmt'])); ?></span></div>
                        <h4 style="font-size:17px;margin:6px 0 0;"><?php echo esc_html($item['title']); ?></h4>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('berita_list', 'berita_list_shortcode_render');

/* =========================================================================
   33. SHORTCODE [galeri_teaser]
   Section promosi galeri (2 foto di sisi kiri-kanan + teks tengah +
   tombol). Foto diambil otomatis dari 2 dokumentasi agenda TERBARU
   (yang punya foto) - tidak perlu input manual lagi.

   Cara pakai (taruh di bagian bawah halaman Home, atau di halaman
   khusus sebelum footer):
   [galeri_teaser hashtag="#SENGKUYUNG" title="Galeri Kebonagung" desc="Dokumentasi kegiatan dan momen kebersamaan Kecamatan Kebonagung." button_text="Lihat Semua Dokumentasi" button_url="/dokumentasi"]
   ========================================================================= */
function galeri_teaser_css() {
    ?>
    <style>
      .gt-wrap { max-width:1300px; width:100%; margin:60px auto; box-sizing:border-box; padding:0 20px; }
      .gt-layout { display:grid; grid-template-columns:1fr 1.3fr 1fr; gap:30px; align-items:center; }
      .gt-img { width:100%; height:420px; object-fit:cover; border-radius:14px; background:#eee; }
      .gt-center { text-align:center; font-family:Georgia,'Times New Roman',serif; }
      .gt-hashtag { font-family:Arial,sans-serif; font-size:13px; font-weight:700; letter-spacing:2px; color:#2f6b4f; margin-bottom:14px; }
      .gt-title { font-size:44px; font-weight:700; color:#1f2937; margin:0 0 18px; line-height:1.2; }
      .gt-desc { font-family:Arial,sans-serif; font-size:15px; color:#6b7280; max-width:420px; margin:0 auto 28px; line-height:1.6; }
      .gt-btn { font-family:Arial,sans-serif; display:inline-block; background:#1f5c3f; color:#fff; padding:16px 34px; border-radius:40px; text-decoration:none; font-weight:700; font-size:15px; }
      .gt-btn:hover { background:#164a32; }

      @media (max-width:900px) {
        .gt-layout { grid-template-columns:1fr; }
        .gt-img { height:220px; }
        .gt-title { font-size:32px; }
      }
    </style>
    <?php
}

function galeri_teaser_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'hashtag'     => '#SENGKUYUNG',
        'title'       => 'Galeri Kebonagung',
        'desc'        => 'Dokumentasi kegiatan dan momen kebersamaan Kecamatan Kebonagung.',
        'button_text' => 'Lihat Semua Dokumentasi',
        'button_url'  => '',
    ), $atts, 'galeri_teaser');

    ob_start();
    galeri_teaser_css();

    // Ambil 2 dokumentasi agenda terbaru yang punya foto, buat foto kiri-kanan
    $dok_query = new WP_Query(array(
        'post_type'      => 'agenda_kegiatan',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => array(array('key' => '_agenda_foto_ids', 'compare' => 'EXISTS')),
    ));
    $foto_urls = array();
    if ($dok_query->have_posts()) {
        $temp = array();
        while ($dok_query->have_posts()) { $dok_query->the_post();
            $foto_ids = get_post_meta(get_the_ID(), '_agenda_foto_ids', true);
            if (empty($foto_ids) || !is_array($foto_ids)) continue;
            $tgl_raw = get_post_meta(get_the_ID(), '_agenda_tanggal', true);
            $ts = $tgl_raw ? strtotime($tgl_raw) : get_the_date('U');
            $img = wp_get_attachment_image_src($foto_ids[0], 'large');
            if ($img) { $temp[] = array('ts' => $ts, 'url' => $img[0]); }
        }
        wp_reset_postdata();
        usort($temp, function($a, $b) { return $b['ts'] <=> $a['ts']; });
        foreach (array_slice($temp, 0, 2) as $t) { $foto_urls[] = $t['url']; }
    }

    $img_left  = isset($foto_urls[0]) ? $foto_urls[0] : '';
    $img_right = isset($foto_urls[1]) ? $foto_urls[1] : '';
    ?>
    <div class="gt-wrap">
        <div class="gt-layout">
            <?php if ($img_left): ?><img class="gt-img" src="<?php echo esc_url($img_left); ?>" alt=""><?php else: ?><div></div><?php endif; ?>

            <div class="gt-center">
                <div class="gt-hashtag"><?php echo esc_html($atts['hashtag']); ?></div>
                <div class="gt-title"><?php echo esc_html($atts['title']); ?></div>
                <?php if ($atts['desc']): ?><div class="gt-desc"><?php echo esc_html($atts['desc']); ?></div><?php endif; ?>
                <?php if ($atts['button_url']): ?>
                    <a class="gt-btn" href="<?php echo esc_url($atts['button_url']); ?>"><?php echo esc_html($atts['button_text']); ?></a>
                <?php endif; ?>
            </div>

            <?php if ($img_right): ?><img class="gt-img" src="<?php echo esc_url($img_right); ?>" alt=""><?php else: ?><div></div><?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('galeri_teaser', 'galeri_teaser_shortcode_render');

/* =========================================================================
   34. PENGATURAN PROFIL KECAMATAN (Settings > Profil Kecamatan)
   Satu halaman buat kelola SEMUA konten Profil: Visi Misi, Selayang
   Pandang (foto + teks + batas wilayah + daftar desa), dan Data
   Kependudukan. Disimpan lewat form POST biasa (admin-post.php),
   BUKAN REST API, jadi aman dari isu blokir WAF.
   ========================================================================= */
function profil_kec_add_settings_page() {
    add_options_page('Profil Kecamatan', 'Profil Kecamatan', 'manage_options', 'profil-kecamatan', 'profil_kec_settings_page_html');
}
add_action('admin_menu', 'profil_kec_add_settings_page');

function profil_kec_get($key, $default = '') {
    $opt = get_option('profil_kec_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

/* Enqueue media picker khusus di halaman settings ini saja */
function profil_kec_admin_enqueue($hook) {
    if ($hook !== 'settings_page_profil-kecamatan') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery');
    $inline_js = "
    jQuery(function(\$){
        var frame;
        \$('#profil-pilih-foto').on('click', function(e){
            e.preventDefault();
            frame = wp.media({ title: 'Pilih Foto Profil', multiple: false, library: { type: 'image' } });
            frame.on('select', function(){
                var att = frame.state().get('selection').first().toJSON();
                \$('#sp_foto_id').val(att.id);
                var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
                \$('#profil-foto-preview').html('<img src=\"'+thumb+'\" style=\"width:120px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ccc;\">');
            });
            frame.open();
        });
    });
    ";
    wp_add_inline_script('jquery', $inline_js);
}
add_action('admin_enqueue_scripts', 'profil_kec_admin_enqueue');

function profil_kec_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    $sp_foto_id = profil_kec_get('sp_foto_id');
    ?>
    <div class="wrap">
        <h1>Profil Kecamatan</h1>
        <?php if ($updated): ?><div class="notice notice-success"><p>Pengaturan tersimpan.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="profil_kec_save">
            <?php wp_nonce_field('profil_kec_save_nonce', 'profil_kec_nonce'); ?>

            <h2>Visi &amp; Misi</h2>
            <table class="form-table">
                <tr><th><label>Visi</label></th><td><textarea name="visi" rows="3" class="large-text"><?php echo esc_textarea(profil_kec_get('visi')); ?></textarea></td></tr>
                <tr><th><label>Misi</label></th><td><textarea name="misi" rows="6" class="large-text" placeholder="1 baris = 1 poin misi"><?php echo esc_textarea(profil_kec_get('misi')); ?></textarea></td></tr>
            </table>

            <h2>Selayang Pandang - Banner</h2>
            <table class="form-table">
                <tr>
                    <th><label>Foto Profil</label></th>
                    <td>
                        <div id="profil-foto-preview" style="margin-bottom:8px;">
                            <?php if ($sp_foto_id && get_attached_file($sp_foto_id)): $thumb = wp_get_attachment_image_src($sp_foto_id, 'thumbnail'); ?>
                                <img src="<?php echo esc_url($thumb[0]); ?>" style="width:120px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ccc;">
                            <?php else: ?>
                                <em style="color:#888;">Belum ada foto.</em>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="sp_foto_id" id="sp_foto_id" value="<?php echo esc_attr($sp_foto_id); ?>">
                        <button type="button" class="button" id="profil-pilih-foto">Pilih Foto</button>
                    </td>
                </tr>
                <tr><th><label>Judul Banner</label></th><td><input type="text" name="sp_judul" class="regular-text" value="<?php echo esc_attr(profil_kec_get('sp_judul', 'Dengan Segala Pesonanya')); ?>"></td></tr>
                <tr><th><label>Deskripsi Banner</label></th><td><textarea name="sp_desc" rows="3" class="large-text"><?php echo esc_textarea(profil_kec_get('sp_desc')); ?></textarea></td></tr>
                <tr><th><label>Teks Dasar Hukum / Luas Wilayah</label></th><td><textarea name="sp_legal" rows="2" class="large-text" placeholder="Contoh: Sebagaimana yang tercantum dalam pasal 3 Perda Nomor 18 tahun 2000, Kecamatan Kebonagung mencakup wilayah seluas 4.199,400 Ha"><?php echo esc_textarea(profil_kec_get('sp_legal')); ?></textarea></td></tr>
            </table>

            <h2>Batas Wilayah</h2>
            <table class="form-table">
                <tr><th><label>Utara</label></th><td><input type="text" name="batas_utara" class="regular-text" value="<?php echo esc_attr(profil_kec_get('batas_utara')); ?>" placeholder="Kecamatan Dempet"></td></tr>
                <tr><th><label>Timur</label></th><td><input type="text" name="batas_timur" class="regular-text" value="<?php echo esc_attr(profil_kec_get('batas_timur')); ?>" placeholder="Kecamatan Godong"></td></tr>
                <tr><th><label>Selatan</label></th><td><input type="text" name="batas_selatan" class="regular-text" value="<?php echo esc_attr(profil_kec_get('batas_selatan')); ?>" placeholder="Kecamatan Gubug"></td></tr>
                <tr><th><label>Barat</label></th><td><input type="text" name="batas_barat" class="regular-text" value="<?php echo esc_attr(profil_kec_get('batas_barat')); ?>" placeholder="Kecamatan Wonosalam"></td></tr>
            </table>

            <h2>Wilayah Administratif (Daftar Desa)</h2>
            <table class="form-table">
                <tr><th><label>Teks Pengantar</label></th><td><textarea name="desa_pengantar" rows="2" class="large-text" placeholder="Contoh: Sedangkan jumlah desa dari Kecamatan Kebonagung terdiri dari 14 Desa yang diambil dari 30 desa yang semula terdapat dalam lingkup wilayah Kecamatan Dempet."><?php echo esc_textarea(profil_kec_get('desa_pengantar')); ?></textarea></td></tr>
                <tr><th><label>Daftar Desa</label></th><td><textarea name="daftar_desa" rows="8" class="large-text" placeholder="1 baris = 1 desa"><?php echo esc_textarea(profil_kec_get('daftar_desa')); ?></textarea></td></tr>
            </table>

            <h2>Sejarah</h2>
            <table class="form-table">
                <tr><th><label>Sejarah &amp; Profil</label></th><td><textarea name="sejarah" rows="8" class="large-text"><?php echo esc_textarea(profil_kec_get('sejarah')); ?></textarea></td></tr>
            </table>

            <h2>Data Kependudukan</h2>
            <table class="form-table">
                <tr><th><label>Tahun Data</label></th><td><input type="text" name="dk_tahun" class="small-text" value="<?php echo esc_attr(profil_kec_get('dk_tahun', date('Y'))); ?>"></td></tr>
                <tr><th><label>Total Penduduk (Jiwa)</label></th><td><input type="text" name="dk_total" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_total')); ?>" placeholder="40.139"></td></tr>
                <tr><th><label>Jumlah Laki-laki</label></th><td><input type="text" name="dk_laki" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_laki')); ?>" placeholder="19.902"></td></tr>
                <tr><th><label>Jumlah Perempuan</label></th><td><input type="text" name="dk_perempuan" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_perempuan')); ?>" placeholder="20.237"></td></tr>
                <tr><th><label>Kepadatan Penduduk</label></th><td><input type="text" name="dk_kepadatan" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_kepadatan')); ?>" placeholder="947/Km&sup2;"></td></tr>
                <tr><th><label>Desa Terpadat</label></th><td><input type="text" name="dk_desa_terpadat" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_desa_terpadat')); ?>" placeholder="Kebonagung"></td></tr>
                <tr><th><label>Angka Kepadatan Tertinggi</label></th><td><input type="text" name="dk_kepadatan_tertinggi" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_kepadatan_tertinggi')); ?>" placeholder="1.369 /Km&sup2;"></td></tr>
                <tr><th><label>Usia Produktif (%)</label></th><td><input type="text" name="dk_usia_produktif_pct" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_usia_produktif_pct')); ?>" placeholder="68%"></td></tr>
                <tr><th><label>Usia Produktif Total (Jiwa)</label></th><td><input type="text" name="dk_usia_produktif_total" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_usia_produktif_total')); ?>" placeholder="27.425"></td></tr>
                <tr><th><label>Angka Kelahiran (CBR)</label></th><td><input type="text" name="dk_cbr" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_cbr')); ?>" placeholder="14,00"></td></tr>
                <tr><th><label>Tren Kelahiran</label></th><td><input type="text" name="dk_cbr_tren" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_cbr_tren')); ?>" placeholder="Turun (Baik)"></td></tr>
                <tr><th><label>Angka Kematian (CDR)</label></th><td><input type="text" name="dk_cdr" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_cdr')); ?>" placeholder="8,46"></td></tr>
                <tr><th><label>Tren Kematian</label></th><td><input type="text" name="dk_cdr_tren" class="regular-text" value="<?php echo esc_attr(profil_kec_get('dk_cdr_tren')); ?>" placeholder="Naik Sedikit"></td></tr>
            </table>

            <?php submit_button('Simpan Semua Pengaturan Profil'); ?>
        </form>
    </div>
    <?php
}

function profil_kec_save_handler() {
    if (!isset($_POST['profil_kec_nonce']) || !wp_verify_nonce($_POST['profil_kec_nonce'], 'profil_kec_save_nonce')) {
        wp_die('Nonce tidak valid.');
    }
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');

    $text_fields = array(
        'sp_judul', 'batas_utara', 'batas_timur', 'batas_selatan', 'batas_barat',
        'dk_tahun', 'dk_total', 'dk_laki', 'dk_perempuan', 'dk_kepadatan',
        'dk_desa_terpadat', 'dk_kepadatan_tertinggi', 'dk_usia_produktif_pct',
        'dk_usia_produktif_total', 'dk_cbr', 'dk_cbr_tren', 'dk_cdr', 'dk_cdr_tren',
    );
    $textarea_fields = array('visi', 'misi', 'sp_desc', 'sp_legal', 'desa_pengantar', 'daftar_desa', 'sejarah');

    $data = array();
    foreach ($text_fields as $f) { $data[$f] = sanitize_text_field($_POST[$f] ?? ''); }
    foreach ($textarea_fields as $f) { $data[$f] = sanitize_textarea_field($_POST[$f] ?? ''); }
    $data['sp_foto_id'] = intval($_POST['sp_foto_id'] ?? 0);

    update_option('profil_kec_settings', $data);
    wp_redirect(admin_url('options-general.php?page=profil-kecamatan&updated=1'));
    exit;
}
add_action('admin_post_profil_kec_save', 'profil_kec_save_handler');

/* =========================================================================
   35. CSS Profil (tema gelap sesuai referensi)
   ========================================================================= */
function profil_css() {
    wp_enqueue_style('dashicons');
    ?>
    <style>
      .pf-wrap { max-width:100%; width:100%; margin:0 auto; font-family:Arial,Helvetica,sans-serif; box-sizing:border-box; padding:0 20px; }

      /* --- Menu grid (4 kartu) --- */
      .pm-wrap { background:#0d1420; border-radius:14px; padding:30px; margin:30px auto; max-width:100%; }
      .pm-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px 40px; }
      .pm-card { display:flex; gap:14px; align-items:flex-start; text-decoration:none; }
      .pm-icon { flex:0 0 44px; width:44px; height:44px; border-radius:10px; background:#163a2a; color:#4ade80; display:flex; align-items:center; justify-content:center; font-size:20px; }
      .pm-text h4 { margin:0 0 4px; color:#fff; font-size:15px; }
      .pm-text p { margin:0; color:#9aa5b5; font-size:13px; line-height:1.5; }
      @media (max-width:800px) { .pm-grid { grid-template-columns:1fr; } }

      /* --- Selayang Pandang --- */
      .sp-banner { background:linear-gradient(135deg,#0f4a2e,#1f7a4d); border-radius:16px; padding:40px; display:grid; grid-template-columns:1fr 1fr; gap:30px; align-items:center; margin-bottom:30px; }
      .sp-banner h2 { color:#dcf5e6; font-size:38px; font-weight:800; margin:0 0 16px; line-height:1.2; }
      .sp-banner p { color:#d7f5e3; font-size:15px; line-height:1.7; margin:0; }
      .sp-banner img { width:100%; border-radius:12px; object-fit:cover; max-height:340px; }

      .sp-legal { color:#d1d5db; font-size:14px; line-height:1.8; background:#0d1420; border-radius:12px; padding:22px 26px; margin-bottom:30px; }
      .sp-legal strong { color:#fff; }

      .sp-batas-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:36px; }
      .sp-batas-card { background:#0d1420; border-radius:10px; padding:18px 20px; }
      .sp-batas-label { color:#4ade80; font-size:12px; font-weight:700; letter-spacing:1px; margin-bottom:8px; }
      .sp-batas-value { color:#fff; font-weight:700; font-size:15px; }

      .sp-section-title { color:#fff; font-size:22px; font-weight:800; margin:0 0 16px; border-left:4px solid #22c55e; padding-left:14px; }
      .sp-section-desc { color:#9aa5b5; font-size:14px; line-height:1.7; margin-bottom:20px; }

      .sp-desa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:36px; }
      .sp-desa-card { display:flex; align-items:center; gap:14px; background:#0d1420; border:1px solid #1f2937; border-radius:10px; padding:16px 18px; }
      .sp-desa-num { flex:0 0 32px; width:32px; height:32px; border-radius:50%; background:#123c24; color:#4ade80; font-weight:700; font-size:13px; display:flex; align-items:center; justify-content:center; }
      .sp-desa-name { color:#86efac; font-weight:700; font-size:14px; }

      .sp-sejarah { color:#d1d5db; font-size:14px; line-height:1.8; margin-bottom:36px; white-space:pre-line; }

      .dk-wrap { margin-bottom:20px; }
      .dk-grid { display:grid; grid-template-columns:1.1fr 1fr 1fr; gap:20px; }
      .dk-main { background:#1f7a4d; border-radius:14px; padding:28px; color:#fff; }
      .dk-main h4 { font-size:22px; margin:0 0 10px; }
      .dk-main p { font-size:13px; opacity:0.9; margin:0 0 20px; }
      .dk-main .angka { font-size:36px; font-weight:800; margin-bottom:4px; }
      .dk-main .satuan { font-size:14px; opacity:0.9; margin-bottom:20px; }
      .dk-main-split { display:flex; gap:20px; border-top:1px solid rgba(255,255,255,0.25); padding-top:16px; }
      .dk-main-split div strong { display:block; font-size:22px; }
      .dk-main-split div span { font-size:11px; opacity:0.85; }

      .dk-card { background:#0d1420; border:1px solid #1f2937; border-radius:12px; padding:18px 20px; display:flex; flex-direction:column; }
      .dk-card-top { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
      .dk-card-icon { width:38px; height:38px; border-radius:8px; background:#163a2a; color:#4ade80; display:flex; align-items:center; justify-content:center; }
      .dk-card-badge { font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; background:#163a2a; color:#86efac; }
      .dk-card h5 { color:#fff; font-size:15px; margin:0 0 4px; }
      .dk-card p { color:#9aa5b5; font-size:12px; margin:0 0 14px; }
      .dk-card-foot { display:flex; justify-content:space-between; border-top:1px solid #1f2937; padding-top:10px; font-size:12px; color:#9aa5b5; }
      .dk-card-foot strong { color:#fff; }
      .dk-tren-baik { color:#4ade80; font-weight:700; }
      .dk-tren-naik { color:#f87171; font-weight:700; }

      /* Wadah gelap pembungkus Selayang Pandang - supaya semua teks putih
         di dalamnya SELALU kontras, apapun warna latar halaman aslinya */
      .sp-shell { background:#0a0f1a; border-radius:20px; padding:40px; }
      @media (max-width:700px) { .sp-shell { padding:24px 18px; } }

      /* --- Visi & Misi (tema terang, terpisah dari Selayang Pandang) --- */
      .vm-wrap { display:block !important; position:relative; width:calc(100% - 48px) !important; max-width:900px !important; margin:40px auto !important; margin-left:auto !important; margin-right:auto !important; padding:0 12px !important; box-sizing:border-box !important; float:none !important; clear:both; overflow:visible !important; }
      .vm-title { display:block; max-width:100%; font-family:Georgia,'Times New Roman',serif; font-size:38px; font-weight:700; color:#14432a; text-align:center; margin:0 0 32px; line-height:1.25; overflow-wrap:anywhere; }
      .vm-badge { display:inline-block; background:#eaf3ee; color:#1f5c3f; font-weight:700; font-size:11px; letter-spacing:2px; padding:6px 16px; border-radius:20px; margin-bottom:16px; text-transform:uppercase; }
      .vm-visi-box { display:block; width:100%; max-width:100%; border-left:4px solid #1f5c3f; background:#fafdfb; padding:24px clamp(18px, 4vw, 28px); border-radius:0 10px 10px 0; margin:0 0 40px; box-sizing:border-box; overflow:visible; }
      .vm-visi-text { display:block; max-width:100%; font-family:Georgia,serif; font-style:italic; font-size:21px; line-height:1.6; color:#1f2937; margin:0; white-space:normal; overflow-wrap:anywhere; word-break:normal; }
      .vm-misi-item { display:flex; width:100%; max-width:100%; gap:16px; align-items:flex-start; margin:0 0 18px; box-sizing:border-box; }
      .vm-misi-num { flex:0 0 32px; width:32px; height:32px; border-radius:50%; background:#1f5c3f; color:#fff; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:13px; }
      .vm-misi-text { flex:1 1 auto; min-width:0; max-width:100%; font-size:15px; line-height:1.7; color:#374151; padding-top:5px; white-space:normal; overflow-wrap:anywhere; word-break:normal; }

      @media (max-width:900px) {
        .sp-banner { grid-template-columns:1fr; }
        .sp-batas-grid { grid-template-columns:repeat(2,1fr); }
        .sp-desa-grid { grid-template-columns:repeat(2,1fr); }
        .dk-grid { grid-template-columns:1fr; }
      }
      @media (max-width:600px) {
        .vm-wrap { width:calc(100% - 32px) !important; margin:28px auto !important; padding:0 8px !important; }
        .vm-title { font-size:28px; margin-bottom:24px; }
        .vm-visi-text { font-size:17px; }
        .vm-visi-box { margin-bottom:32px; }
        .vm-misi-item { gap:12px; }
      }
    </style>
    <?php
}

/* =========================================================================
   36. SHORTCODE [profil_menu]
   Grid 4 kartu menu (gambar 1): Visi Misi, Selayang Pandang, Sapa
   Warga, Daftar Pegawai. Link tiap kartu diatur lewat atribut.

   Cara pakai:
   [profil_menu visi_url="/visi-misi" selayang_url="/selayang-pandang" sapa_url="/sapa-warga" pegawai_url="/kepengurusan"]
   ========================================================================= */
function profil_menu_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'visi_url'     => '#',
        'selayang_url' => '#',
        'sapa_url'     => '#',
        'pegawai_url'  => '#',
        'desa_url'     => '#',
    ), $atts, 'profil_menu');

    ob_start();
    profil_css();
    ?>
    <div class="pf-wrap">
        <div class="pm-wrap">
            <div class="pm-grid">
                <a class="pm-card" href="<?php echo esc_url($atts['visi_url']); ?>">
                    <div class="pm-icon"><span class="dashicons dashicons-media-text"></span></div>
                    <div class="pm-text"><h4>Visi dan Misi</h4><p>Berisi informasi mengenai visi dan misi menuju Kecamatan Kebonagung Istimewa</p></div>
                </a>
                <a class="pm-card" href="<?php echo esc_url($atts['selayang_url']); ?>">
                    <div class="pm-icon"><span class="dashicons dashicons-info"></span></div>
                    <div class="pm-text"><h4>Selayang Pandang</h4><p>Cari tahu sejarah, pimpinan, dan pemerintahan Kecamatan Kebonagung</p></div>
                </a>
                <a class="pm-card" href="<?php echo esc_url($atts['sapa_url']); ?>">
                    <div class="pm-icon"><span class="dashicons dashicons-megaphone"></span></div>
                    <div class="pm-text"><h4>Sapa Warga</h4><p>Sampaikan aduan &amp; aspirasi Anda kepada pemerintah Kecamatan Kebonagung secara langsung</p></div>
                </a>
                <a class="pm-card" href="<?php echo esc_url($atts['pegawai_url']); ?>">
                    <div class="pm-icon"><span class="dashicons dashicons-groups"></span></div>
                    <div class="pm-text"><h4>Daftar Pegawai</h4><p>Mengenal para pegawai yang berdedikasi melayani masyarakat Kecamatan Kebonagung</p></div>
                </a>
                <a class="pm-card" href="<?php echo esc_url($atts['desa_url']); ?>">
                    <div class="pm-icon"><span class="dashicons dashicons-location-alt"></span></div>
                    <div class="pm-text"><h4>Profil 14 Desa</h4><p>Informasi lengkap profil, lurah, dan data kependudukan 14 desa di Kecamatan Kebonagung</p></div>
                </a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('profil_menu', 'profil_menu_shortcode_render');

/* =========================================================================
   37. SHORTCODE [visi_misi]
   Tampilkan Visi (kutipan besar) + Misi (daftar bernomor dengan
   lingkaran angka). Tema terang, sengaja terpisah dari Selayang
   Pandang yang bertema gelap.
   ========================================================================= */
function visi_misi_shortcode_render() {
    ob_start();
    profil_css();
    $visi = profil_kec_get('visi');
    $misi_raw = profil_kec_get('misi');
    $misi = array_filter(array_map('trim', explode("\n", $misi_raw)));
    ?>
    <div class="vm-wrap">
        <div class="vm-title">Visi &amp; Misi</div>

        <?php if ($visi): ?>
            <div class="vm-badge">VISI</div>
            <div class="vm-visi-box">
                <p class="vm-visi-text">&ldquo;<?php echo esc_html($visi); ?>&rdquo;</p>
            </div>
        <?php endif; ?>

        <?php if (!empty($misi)): ?>
            <div class="vm-badge">MISI</div>
            <div style="margin-top:16px;">
                <?php foreach ($misi as $i => $item): ?>
                    <div class="vm-misi-item">
                        <div class="vm-misi-num"><?php echo $i + 1; ?></div>
                        <div class="vm-misi-text"><?php echo esc_html($item); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$visi && empty($misi)): ?>
            <?php if (current_user_can('manage_options')): ?>
                <p style="text-align:center;color:#888;">Visi &amp; Misi belum diisi. Isi lewat <strong>Settings &rarr; Profil Kecamatan</strong>.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('visi_misi', 'visi_misi_shortcode_render');

/* =========================================================================
   38. SHORTCODE [selayang_pandang]
   Section lengkap: banner foto+teks, batas wilayah, wilayah
   administratif (daftar desa), sejarah, dan data kependudukan.
   ========================================================================= */
function selayang_pandang_shortcode_render() {
    ob_start();
    profil_css();

    $foto_id = profil_kec_get('sp_foto_id');
    $foto_url = ($foto_id && get_attached_file($foto_id)) ? wp_get_attachment_url($foto_id) : '';
    $daftar_desa = array_filter(array_map('trim', explode("\n", profil_kec_get('daftar_desa'))));
    $cbr_tren = profil_kec_get('dk_cbr_tren');
    $cdr_tren = profil_kec_get('dk_cdr_tren');
    ?>
    <div class="pf-wrap">
    <div class="sp-shell">
        <div class="sp-banner">
            <div>
                <h2><?php echo esc_html(profil_kec_get('sp_judul', 'Dengan Segala Pesonanya')); ?></h2>
                <p><?php echo esc_html(profil_kec_get('sp_desc')); ?></p>
            </div>
            <?php if ($foto_url): ?><img src="<?php echo esc_url($foto_url); ?>" alt=""><?php endif; ?>
        </div>

        <?php if (profil_kec_get('sp_legal')): ?>
            <div class="sp-legal"><?php echo nl2br(esc_html(profil_kec_get('sp_legal'))); ?></div>
        <?php endif; ?>

        <?php if (profil_kec_get('batas_utara') || profil_kec_get('batas_timur') || profil_kec_get('batas_selatan') || profil_kec_get('batas_barat')): ?>
        <div class="sp-batas-grid">
            <div class="sp-batas-card"><div class="sp-batas-label">UTARA</div><div class="sp-batas-value"><?php echo esc_html(profil_kec_get('batas_utara')); ?></div></div>
            <div class="sp-batas-card"><div class="sp-batas-label">TIMUR</div><div class="sp-batas-value"><?php echo esc_html(profil_kec_get('batas_timur')); ?></div></div>
            <div class="sp-batas-card"><div class="sp-batas-label">SELATAN</div><div class="sp-batas-value"><?php echo esc_html(profil_kec_get('batas_selatan')); ?></div></div>
            <div class="sp-batas-card"><div class="sp-batas-label">BARAT</div><div class="sp-batas-value"><?php echo esc_html(profil_kec_get('batas_barat')); ?></div></div>
        </div>
        <?php endif; ?>

        <?php if (!empty($daftar_desa)): ?>
        <div class="sp-section-title">Wilayah Administratif</div>
        <?php if (profil_kec_get('desa_pengantar')): ?><div class="sp-section-desc"><?php echo esc_html(profil_kec_get('desa_pengantar')); ?></div><?php endif; ?>
        <div class="sp-desa-grid">
            <?php foreach ($daftar_desa as $i => $desa): ?>
                <div class="sp-desa-card">
                    <div class="sp-desa-num"><?php echo $i + 1; ?></div>
                    <div class="sp-desa-name"><?php echo esc_html($desa); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (profil_kec_get('sejarah')): ?>
        <div class="sp-section-title">Sejarah &amp; Profil</div>
        <div class="sp-sejarah"><?php echo nl2br(esc_html(profil_kec_get('sejarah'))); ?></div>
        <?php endif; ?>

        <?php if (profil_kec_get('dk_total')): ?>
        <div class="dk-wrap">
            <div class="sp-section-title"><span class="dashicons dashicons-chart-bar" style="vertical-align:middle;"></span> Data Kependudukan (<?php echo esc_html(profil_kec_get('dk_tahun')); ?>)</div>
            <div class="dk-grid">
                <div class="dk-main">
                    <h4>Total Penduduk</h4>
                    <p>Jumlah penduduk Kecamatan Kebonagung berdasarkan hasil Proyeksi Penduduk <?php echo esc_html(profil_kec_get('dk_tahun')); ?>.</p>
                    <div class="angka"><?php echo esc_html(profil_kec_get('dk_total')); ?></div>
                    <div class="satuan">Jiwa</div>
                    <div class="dk-main-split">
                        <div><strong><?php echo esc_html(profil_kec_get('dk_laki')); ?></strong><span>LAKI-LAKI</span></div>
                        <div><strong><?php echo esc_html(profil_kec_get('dk_perempuan')); ?></strong><span>PEREMPUAN</span></div>
                    </div>
                </div>

                <div class="dk-card">
                    <div class="dk-card-top"><div class="dk-card-icon"><span class="dashicons dashicons-groups"></span></div><div class="dk-card-badge"><?php echo esc_html(profil_kec_get('dk_kepadatan')); ?></div></div>
                    <h5>Kepadatan Penduduk</h5>
                    <p>Rata-rata kepadatan penduduk.</p>
                    <div class="dk-card-foot"><span>Tertinggi: <?php echo esc_html(profil_kec_get('dk_desa_terpadat')); ?></span><strong><?php echo esc_html(profil_kec_get('dk_kepadatan_tertinggi')); ?></strong></div>
                </div>

                <div class="dk-card">
                    <div class="dk-card-top"><div class="dk-card-icon"><span class="dashicons dashicons-portfolio"></span></div><div class="dk-card-badge"><?php echo esc_html(profil_kec_get('dk_usia_produktif_pct')); ?></div></div>
                    <h5>Usia Produktif</h5>
                    <p>Penduduk usia 15-64 tahun.</p>
                    <div class="dk-card-foot"><span>Total</span><strong><?php echo esc_html(profil_kec_get('dk_usia_produktif_total')); ?> Jiwa</strong></div>
                </div>

                <div class="dk-card">
                    <div class="dk-card-top"><div class="dk-card-icon"><span class="dashicons dashicons-clock"></span></div><div class="dk-card-badge">CBR <?php echo esc_html(profil_kec_get('dk_cbr')); ?></div></div>
                    <h5>Angka Kelahiran</h5>
                    <p>Crude Birth Ratio per 1.000 penduduk.</p>
                    <div class="dk-card-foot"><span>Tren</span><strong class="<?php echo (stripos($cbr_tren, 'turun') !== false) ? 'dk-tren-baik' : 'dk-tren-naik'; ?>"><?php echo esc_html($cbr_tren); ?></strong></div>
                </div>

                <div class="dk-card">
                    <div class="dk-card-top"><div class="dk-card-icon"><span class="dashicons dashicons-warning"></span></div><div class="dk-card-badge">CDR <?php echo esc_html(profil_kec_get('dk_cdr')); ?></div></div>
                    <h5>Angka Kematian</h5>
                    <p>Crude Death Ratio per 1.000 penduduk.</p>
                    <div class="dk-card-foot"><span>Tren</span><strong class="<?php echo (stripos($cdr_tren, 'naik') !== false) ? 'dk-tren-naik' : 'dk-tren-baik'; ?>"><?php echo esc_html($cdr_tren); ?></strong></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('selayang_pandang', 'selayang_pandang_shortcode_render');

/* =========================================================================
   39. CUSTOM POST TYPE "Testimoni"
   Warga bisa kirim testimoni lewat form publik ([testimoni_form]).
   Testimoni baru otomatis berstatus "Pending" (BELUM tampil di
   halaman depan) sampai admin membuka wp-admin dan mengubahnya jadi
   "Publish" - ini mencegah spam/komentar sembarangan langsung tayang.
   Admin CRUD penuh: Edit isi, Approve (Publish), atau Hapus/Trash,
   semua lewat menu Testimoni seperti Post biasa.
   ========================================================================= */
function testimoni_register_cpt() {
    register_post_type('testimoni', array(
        'labels' => array(
            'name'               => 'Testimoni',
            'singular_name'      => 'Testimoni',
            'add_new'            => 'Tambah Testimoni',
            'add_new_item'       => 'Tambah Testimoni Baru',
            'edit_item'          => 'Edit Testimoni',
            'all_items'          => 'Semua Testimoni',
            'search_items'       => 'Cari Testimoni',
            'not_found'          => 'Belum ada testimoni.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-format-quote',
        'menu_position'       => 25,
        'supports'            => array('title'),
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'testimoni_register_cpt');

/* Tambahkan status "Pending" ke tampilan filter/kolom biar admin gampang lihat mana yang perlu di-review */
function testimoni_admin_columns($columns) {
    $columns['testimoni_rating'] = 'Rating';
    $columns['testimoni_label']  = 'Label';
    return $columns;
}
add_filter('manage_testimoni_posts_columns', 'testimoni_admin_columns');

function testimoni_admin_column_content($column, $post_id) {
    if ($column === 'testimoni_rating') {
        $r = intval(get_post_meta($post_id, '_testimoni_rating', true));
        echo str_repeat('&#9733;', $r) . str_repeat('&#9734;', 5 - $r);
    }
    if ($column === 'testimoni_label') {
        echo esc_html(get_post_meta($post_id, '_testimoni_label', true));
    }
}
add_action('manage_testimoni_posts_custom_column', 'testimoni_admin_column_content', 10, 2);

function testimoni_add_meta_box() {
    add_meta_box('testimoni_detail', 'Isi Testimoni', 'testimoni_meta_box_html', 'testimoni', 'normal', 'high');
}
add_action('add_meta_boxes', 'testimoni_add_meta_box');

function testimoni_meta_box_html($post) {
    wp_nonce_field('testimoni_save_meta', 'testimoni_meta_nonce');
    $isi    = get_post_meta($post->ID, '_testimoni_isi', true);
    $rating = get_post_meta($post->ID, '_testimoni_rating', true);
    $rating = $rating ? $rating : 5;
    $label  = get_post_meta($post->ID, '_testimoni_label', true);
    ?>
    <p>
        <label><strong>Isi Testimoni</strong></label><br>
        <textarea name="testimoni_isi" rows="4" style="width:100%;max-width:600px;"><?php echo esc_textarea($isi); ?></textarea>
    </p>
    <p>
        <label><strong>Rating</strong></label><br>
        <select name="testimoni_rating">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?php echo $i; ?>" <?php selected($rating, $i); ?>><?php echo str_repeat('★', $i); ?> (<?php echo $i; ?>)</option>
            <?php endfor; ?>
        </select>
    </p>
    <p>
        <label><strong>Label / Asal</strong></label><br>
        <input type="text" name="testimoni_label" value="<?php echo esc_attr($label); ?>" style="width:100%;max-width:400px;" placeholder="Contoh: Warga Desa Kebonagung">
    </p>
    <p style="color:#777;">
        Nama pengirim diisi di kotak <strong>Judul</strong> paling atas.
        <strong>Testimoni baru otomatis berstatus "Pending"</strong> - ubah Status jadi
        "Published" di sisi kanan (kotak Publish) untuk menyetujui &amp; menampilkannya di halaman depan.
    </p>
    <?php
}

function testimoni_save_meta($post_id) {
    if (!isset($_POST['testimoni_meta_nonce']) || !wp_verify_nonce($_POST['testimoni_meta_nonce'], 'testimoni_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['testimoni_isi'])) update_post_meta($post_id, '_testimoni_isi', sanitize_textarea_field($_POST['testimoni_isi']));
    if (isset($_POST['testimoni_rating'])) update_post_meta($post_id, '_testimoni_rating', max(1, min(5, intval($_POST['testimoni_rating']))));
    if (isset($_POST['testimoni_label'])) update_post_meta($post_id, '_testimoni_label', sanitize_text_field($_POST['testimoni_label']));
}
add_action('save_post_testimoni', 'testimoni_save_meta');

/* =========================================================================
   40. HANDLER SUBMIT TESTIMONI (form publik, tanpa login)
   Lewat admin-post.php form POST biasa, BUKAN REST API, jadi aman
   dari isu blokir WAF. Ada honeypot sederhana buat tangkal bot/spam.
   ========================================================================= */
function testimoni_submit_handler() {
    if (!isset($_POST['testimoni_nonce']) || !wp_verify_nonce($_POST['testimoni_nonce'], 'testimoni_submit_nonce')) {
        wp_die('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }
    // Honeypot: field tersembunyi ini HARUS kosong kalau diisi manusia. Bot biasanya isi semua field.
    if (!empty($_POST['website_hp'])) {
        wp_die('Terdeteksi sebagai spam.');
    }

    $nama   = sanitize_text_field($_POST['testimoni_nama'] ?? '');
    $label  = sanitize_text_field($_POST['testimoni_label'] ?? '');
    $isi    = sanitize_textarea_field($_POST['testimoni_isi'] ?? '');
    $rating = isset($_POST['testimoni_rating']) ? max(1, min(5, intval($_POST['testimoni_rating']))) : 5;

    $redirect_to = wp_get_referer() ? wp_get_referer() : home_url();

    if (!$nama || !$isi) {
        wp_redirect(add_query_arg('testimoni_status', 'error', $redirect_to));
        exit;
    }

    $post_id = wp_insert_post(array(
        'post_title'  => $nama,
        'post_type'   => 'testimoni',
        'post_status' => 'pending', // WAJIB di-approve admin dulu di wp-admin
    ));

    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, '_testimoni_isi', $isi);
        update_post_meta($post_id, '_testimoni_rating', $rating);
        update_post_meta($post_id, '_testimoni_label', $label);
    }

    wp_redirect(add_query_arg('testimoni_status', 'success', $redirect_to));
    exit;
}
add_action('admin_post_testimoni_submit', 'testimoni_submit_handler');
add_action('admin_post_nopriv_testimoni_submit', 'testimoni_submit_handler');

/* =========================================================================
   41. CSS Testimoni (tema krem + hijau tua, sesuai referensi)
   ========================================================================= */
function testimoni_css() {
    ?>
    <style>
      .tm-wrap { max-width:1200px !important; width:100% !important; margin:50px auto !important; box-sizing:border-box !important; padding:0 20px !important; font-family:Georgia,'Times New Roman',serif; float:none !important; }
      .tm-wrap .tm-header { display:grid; grid-template-columns:minmax(0, 1fr) auto; gap:24px; align-items:center; margin:0 0 24px !important; padding:0; min-height:0; height:auto; }
      .tm-label { font-family:Arial,sans-serif; font-size:12px; font-weight:700; letter-spacing:2px; color:#1f5c3f; margin-bottom:10px; }
      .tm-title { font-size:42px; font-weight:700; color:#14432a; margin:0; line-height:1.2; }
      .tm-summary { background:#fff; border-radius:14px; padding:18px 24px; display:flex; align-items:center; gap:14px; font-family:Arial,sans-serif; }
      .tm-summary-stars { color:#1f5c3f; font-size:15px; }
      .tm-summary-score { font-size:20px; font-weight:800; color:#111827; }
      .tm-summary-count { font-size:12px; color:#6b7280; }

      .tm-scroll-outer { position:relative; width:100%; min-height:0; height:auto; }
      .tm-grid {
        display:flex !important;
        gap:22px;
        overflow-x:auto;
        overflow-y:hidden;
        scroll-snap-type:x mandatory;
        padding:6px 6px 18px;
        scrollbar-width:thin;
        scroll-behavior:smooth;
        align-items:stretch;
      }
      .tm-card {
        background:#fff !important;
        border:1px solid #eee;
        border-radius:14px !important;
        padding:26px !important;
        display:flex !important;
        flex-direction:column;
        box-shadow:0 2px 12px rgba(0,0,0,0.05);
        flex:0 0 calc((100% - 44px) / 3);
        min-width:0;
        max-width:none;
        min-height:300px;
        height:auto;
        scroll-snap-align:start;
        box-sizing:border-box;
      }
      .tm-quote { color:#c9dfd0; font-size:34px; line-height:1; margin-bottom:14px; font-family:Georgia,serif; }
      .tm-text { font-size:16px; color:#1f2937; line-height:1.6; margin:0 0 20px; flex:1; }
      .tm-foot { display:flex; align-items:center; justify-content:space-between; gap:10px; border-top:1px solid #eee; padding-top:16px; font-family:Arial,sans-serif; }
      .tm-person { display:flex; align-items:center; gap:12px; }
      .tm-avatar { width:42px; height:42px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:15px; flex:0 0 42px; }
      .tm-name { font-weight:700; font-size:14px; color:#111827; }
      .tm-person-label { font-size:11px; color:#1f5c3f; font-weight:700; letter-spacing:0.5px; text-transform:uppercase; }
      .tm-stars { color:#1f5c3f; font-size:14px; white-space:nowrap; }

      .tm-nav-arrow {
        position:absolute; top:45%; transform:translateY(-50%);
        background:#fff; border:1px solid #ddd; color:#1f5c3f;
        width:40px; height:40px; border-radius:50%;
        font-size:16px; cursor:pointer; z-index:3;
        box-shadow:0 2px 6px rgba(0,0,0,0.15);
        display:flex; align-items:center; justify-content:center;
        font-family:Arial,sans-serif;
      }
      .tm-nav-arrow:hover { background:#f2f2f2; }
      .tm-nav-prev { left:-16px; }
      .tm-nav-next { right:-16px; }
      .tm-nav-arrow[hidden] { display:none; }

      /* --- Form submit testimoni --- */
      .tf-wrap { display:block !important; width:calc(100% - 48px) !important; max-width:720px !important; margin:40px auto !important; margin-left:auto !important; margin-right:auto !important; padding:clamp(20px, 4vw, 36px) !important; box-sizing:border-box !important; float:none !important; position:relative; left:auto !important; right:auto !important; font-family:Arial,sans-serif; background:#fff; border:1px solid #e5e7eb; border-radius:14px; box-shadow:0 4px 20px rgba(0,0,0,0.06); }
      .tf-title { font-family:Georgia,serif; font-size:24px; font-weight:700; color:#14432a; margin:0 0 20px; text-align:center; }
      .tf-wrap form { display:block; width:100%; max-width:100%; margin:0; }
      .tf-field { margin-bottom:16px; }
      .tf-field label { display:block; width:auto; font-size:13px; font-weight:700; color:#374151; margin:0 0 6px; text-align:left; }
      .tf-field input[type=text], .tf-field textarea, .tf-field select {
        display:block; width:100% !important; max-width:100% !important; min-width:0; margin:0; padding:10px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; line-height:1.5; box-sizing:border-box !important; font-family:Arial,sans-serif;
      }
      .tf-submit { display:block; background:#1f5c3f; color:#fff; border:none; padding:12px 28px; border-radius:8px; font-weight:700; font-size:14px; cursor:pointer; width:100% !important; box-sizing:border-box; }
      .tf-submit:hover { background:#164a32; }
      .tf-msg-success { background:#eafaf0; color:#166534; padding:12px 16px; border-radius:8px; font-size:14px; margin-bottom:16px; }
      .tf-msg-error { background:#fdecec; color:#b91c1c; padding:12px 16px; border-radius:8px; font-size:14px; margin-bottom:16px; }
      .tf-honeypot { position:absolute; left:-9999px; opacity:0; height:0; }

      @media (max-width:800px) {
        .tm-wrap .tm-header { grid-template-columns:1fr; }
        .tm-title { font-size:28px; }
        .tf-wrap { width:calc(100% - 32px) !important; margin:28px auto !important; padding:20px !important; }
      }
      @media (max-width:900px) {
        .tm-card { flex-basis:calc((100% - 22px) / 2); }
      }
      @media (max-width:560px) {
        .tm-card { flex-basis:100%; }
        .tm-nav-prev { left:-8px; }
        .tm-nav-next { right:-8px; }
      }
    </style>
    <?php
}

function testimoni_avatar_color($seed) {
    $colors = array('#1f5c3f', '#2563eb', '#b45309', '#7c3aed', '#0f766e', '#be185d');
    $idx = abs(crc32($seed)) % count($colors);
    return $colors[$idx];
}

/* =========================================================================
   42. SHORTCODE [testimoni_list]
   Header + kartu rata-rata rating + grid testimoni yang SUDAH di-
   approve admin (status Published saja yang tampil).

   Cara pakai:
   [testimoni_list title="Kata Mereka Tentang Kebonagung" label="KIND WORDS"]
   Tambahkan limit="3" untuk membatasi jumlah kartu.
   ========================================================================= */
function testimoni_list_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'title' => 'Kata Mereka Tentang Kebonagung',
        'label' => 'KATA WARGA',
        'limit' => 0,
    ), $atts, 'testimoni_list');

    ob_start();
    testimoni_css();

    // Ambil SEMUA testimoni published buat hitung rata-rata rating & total
    $all_query = new WP_Query(array(
        'post_type'      => 'testimoni',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ));
    $total = 0; $sum_rating = 0;
    if ($all_query->have_posts()) {
        while ($all_query->have_posts()) { $all_query->the_post();
            $sum_rating += intval(get_post_meta(get_the_ID(), '_testimoni_rating', true));
            $total++;
        }
        wp_reset_postdata();
    }
    $avg = $total > 0 ? round($sum_rating / $total, 1) : 0;

    // Tampilkan semua testimoni kecuali shortcode memberi batas limit positif.
    $limit = max(0, (int) $atts['limit']);
    $show_query = new WP_Query(array(
        'post_type'      => 'testimoni',
        'posts_per_page' => $limit > 0 ? $limit : -1,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));
    $shown_count = count($show_query->posts);

    if ($total === 0) {
        if (current_user_can('edit_posts')) {
            return '<p style="text-align:center;color:#888;padding:30px;">Belum ada testimoni yang disetujui. Cek menu <strong>Testimoni</strong> di wp-admin untuk approve testimoni yang masuk.</p>';
        }
        return '';
    }
    ?>
    <?php $tm_uid = 'tm-' . mt_rand(1000, 9999); ?>
    <div class="tm-wrap">
        <div class="tm-header">
            <div>
                <div class="tm-label"><?php echo esc_html($atts['label']); ?></div>
                <h2 class="tm-title"><?php echo esc_html($atts['title']); ?></h2>
            </div>
            <div class="tm-summary">
                <div class="tm-summary-stars"><?php echo str_repeat('&#9733;', round($avg)); echo str_repeat('&#9734;', 5 - round($avg)); ?></div>
                <div>
                    <div class="tm-summary-score"><?php echo esc_html($avg); ?>/5</div>
                    <div class="tm-summary-count"><?php echo esc_html($total); ?>+ ulasan warga</div>
                </div>
            </div>
        </div>

        <div class="tm-scroll-outer">
            <?php if ($shown_count > 1): ?><button type="button" class="tm-nav-arrow tm-nav-prev" aria-label="Testimoni sebelumnya" data-tm-direction="-1" hidden>&#10094;</button><?php endif; ?>
            <div class="tm-grid" id="<?php echo esc_attr($tm_uid); ?>">
                <?php if ($show_query->have_posts()): while ($show_query->have_posts()): $show_query->the_post();
                    $isi    = get_post_meta(get_the_ID(), '_testimoni_isi', true);
                    $rating = intval(get_post_meta(get_the_ID(), '_testimoni_rating', true));
                    $label  = get_post_meta(get_the_ID(), '_testimoni_label', true);
                    $nama   = get_the_title();
                    $initial = mb_strtoupper(mb_substr($nama, 0, 1));
                    ?>
                    <div class="tm-card">
                        <div class="tm-quote">&#8220;</div>
                        <p class="tm-text"><?php echo esc_html($isi); ?></p>
                        <div class="tm-foot">
                            <div class="tm-person">
                                <div class="tm-avatar" style="background:<?php echo esc_attr(testimoni_avatar_color($nama)); ?>;"><?php echo esc_html($initial); ?></div>
                                <div>
                                    <div class="tm-name"><?php echo esc_html($nama); ?></div>
                                    <?php if ($label): ?><div class="tm-person-label"><?php echo esc_html($label); ?></div><?php endif; ?>
                                </div>
                            </div>
                            <div class="tm-stars"><?php echo str_repeat('&#9733;', $rating); echo str_repeat('&#9734;', 5 - $rating); ?></div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
            <?php if ($shown_count > 1): ?><button type="button" class="tm-nav-arrow tm-nav-next" aria-label="Testimoni berikutnya" data-tm-direction="1" hidden>&#10095;</button><?php endif; ?>
        </div>
    </div>

    <?php if ($shown_count > 1): ?>
    <script>
    (function(){
        var track = document.getElementById('<?php echo esc_js($tm_uid); ?>');
        if (!track) return;
        var outer = track.parentElement;
        var previous = outer.querySelector('[data-tm-direction="-1"]');
        var next = outer.querySelector('[data-tm-direction="1"]');
        var timer;
        var paused = false;

        function scrollByCard(dir){
            var card = track.querySelector('.tm-card');
            if (!card) return;
            var gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
            var maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 1) return;
            if (dir > 0 && track.scrollLeft >= maxScroll - 2) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                return;
            }
            track.scrollBy({ left: dir * (card.getBoundingClientRect().width + gap), behavior: 'smooth' });
        }

        function stopAutoplay(){
            window.clearInterval(timer);
        }

        function startAutoplay(){
            stopAutoplay();
            if (paused || document.hidden || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            timer = window.setInterval(function(){ scrollByCard(1); }, 4500);
        }

        function updateControls(){
            var hasOverflow = track.scrollWidth > track.clientWidth + 1;
            if (previous) previous.hidden = !hasOverflow;
            if (next) next.hidden = !hasOverflow;
            if (!hasOverflow) stopAutoplay();
            else startAutoplay();
        }

        if (previous) previous.addEventListener('click', function(){ scrollByCard(-1); });
        if (next) next.addEventListener('click', function(){ scrollByCard(1); });
        outer.addEventListener('mouseenter', function(){ paused = true; stopAutoplay(); });
        outer.addEventListener('mouseleave', function(){ paused = false; startAutoplay(); });
        outer.addEventListener('focusin', function(){ paused = true; stopAutoplay(); });
        outer.addEventListener('focusout', function(){ paused = false; startAutoplay(); });
        document.addEventListener('visibilitychange', startAutoplay);
        window.addEventListener('resize', updateControls);
        updateControls();
    })();
    </script>
    <?php endif; ?>
    <?php
    return ob_get_clean();
}
add_shortcode('testimoni_list', 'testimoni_list_shortcode_render');

/* =========================================================================
   43. SHORTCODE [testimoni_form]
   Form publik buat warga kirim testimoni. Tempel di halaman yang
   sama dengan [testimoni_list], atau halaman terpisah.
   ========================================================================= */
function testimoni_form_shortcode_render($atts) {
    $atts = shortcode_atts(array(
        'title' => 'Bagikan Pengalaman Anda',
    ), $atts, 'testimoni_form');

    ob_start();
    testimoni_css();

    $status = isset($_GET['testimoni_status']) ? sanitize_text_field($_GET['testimoni_status']) : '';
    ?>
    <div class="tf-wrap">
        <div class="tf-title"><?php echo esc_html($atts['title']); ?></div>

        <?php if ($status === 'success'): ?>
            <div class="tf-msg-success">Terima kasih! Testimoni Anda sudah kami terima dan akan tampil setelah disetujui oleh admin.</div>
        <?php elseif ($status === 'error'): ?>
            <div class="tf-msg-error">Nama dan Testimoni wajib diisi. Silakan coba lagi.</div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="testimoni_submit">
            <?php wp_nonce_field('testimoni_submit_nonce', 'testimoni_nonce'); ?>
            <input type="text" name="website_hp" class="tf-honeypot" tabindex="-1" autocomplete="off">

            <div class="tf-field">
                <label>Nama</label>
                <input type="text" name="testimoni_nama" required maxlength="100">
            </div>
            <div class="tf-field">
                <label>Asal / Label (opsional)</label>
                <input type="text" name="testimoni_label" maxlength="100" placeholder="Contoh: Warga Desa Kebonagung">
            </div>
            <div class="tf-field">
                <label>Rating</label>
                <select name="testimoni_rating">
                    <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; - Sangat Puas</option>
                    <option value="4">&#9733;&#9733;&#9733;&#9733; - Puas</option>
                    <option value="3">&#9733;&#9733;&#9733; - Cukup</option>
                    <option value="2">&#9733;&#9733; - Kurang</option>
                    <option value="1">&#9733; - Tidak Puas</option>
                </select>
            </div>
            <div class="tf-field">
                <label>Testimoni Anda</label>
                <textarea name="testimoni_isi" rows="4" required maxlength="500"></textarea>
            </div>
            <button type="submit" class="tf-submit">Kirim Testimoni</button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('testimoni_form', 'testimoni_form_shortcode_render');

/* =========================================================================
   44. PENGATURAN PROFIL CAMAT (Settings > Profil Camat)
   Sama pola dengan "Info Layanan" dan "Profil Kecamatan" - satu
   halaman pengaturan buat CRUD data Camat: Nama, Foto, Biodata
   (tempat/tanggal lahir, agama, alamat, dll), Riwayat Pendidikan,
   dan Riwayat Tugas/Jabatan. Disimpan lewat form POST biasa
   (admin-post.php), BUKAN REST API, jadi aman dari isu blokir WAF.
   ========================================================================= */
function camat_add_settings_page() {
    add_options_page('Profil Camat', 'Profil Camat', 'manage_options', 'profil-camat', 'camat_settings_page_html');
}
add_action('admin_menu', 'camat_add_settings_page');

function camat_get($key, $default = '') {
    $opt = get_option('camat_profil_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

function camat_admin_enqueue($hook) {
    if ($hook !== 'settings_page_profil-camat') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery');
    $inline_js = "
    jQuery(function(\$){
        var frame;
        \$('#camat-pilih-foto').on('click', function(e){
            e.preventDefault();
            frame = wp.media({ title: 'Pilih Foto Camat', multiple: false, library: { type: 'image' } });
            frame.on('select', function(){
                var att = frame.state().get('selection').first().toJSON();
                \$('#camat_foto_id').val(att.id);
                var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
                \$('#camat-foto-preview').html('<img src=\"'+thumb+'\" style=\"width:110px;height:140px;object-fit:cover;border-radius:8px;border:1px solid #ccc;\">');
            });
            frame.open();
        });
    });
    ";
    wp_add_inline_script('jquery', $inline_js);
}
add_action('admin_enqueue_scripts', 'camat_admin_enqueue');

function camat_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    $foto_id = camat_get('foto_id');
    ?>
    <div class="wrap">
        <h1>Profil Camat</h1>
        <?php if ($updated): ?><div class="notice notice-success"><p>Pengaturan tersimpan.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="camat_save">
            <?php wp_nonce_field('camat_save_nonce', 'camat_nonce'); ?>

            <h2>Data Utama</h2>
            <table class="form-table">
                <tr>
                    <th><label>Foto Camat</label></th>
                    <td>
                        <div id="camat-foto-preview" style="margin-bottom:8px;">
                            <?php if ($foto_id && get_attached_file($foto_id)): $thumb = wp_get_attachment_image_src($foto_id, 'thumbnail'); ?>
                                <img src="<?php echo esc_url($thumb[0]); ?>" style="width:110px;height:140px;object-fit:cover;border-radius:8px;border:1px solid #ccc;">
                            <?php else: ?>
                                <em style="color:#888;">Belum ada foto.</em>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="camat_foto_id" id="camat_foto_id" value="<?php echo esc_attr($foto_id); ?>">
                        <button type="button" class="button" id="camat-pilih-foto">Pilih Foto</button>
                    </td>
                </tr>
                <tr><th><label>Nama Lengkap &amp; Gelar</label></th><td><input type="text" name="nama" class="regular-text" value="<?php echo esc_attr(camat_get('nama')); ?>" placeholder="Contoh: Drs. Ahmad Susanto, M.M."></td></tr>
                <tr><th><label>Jabatan Saat Ini</label></th><td><input type="text" name="jabatan" class="regular-text" value="<?php echo esc_attr(camat_get('jabatan', 'Camat Kebonagung')); ?>"></td></tr>
                <tr><th><label>Sambutan / Kata Pengantar</label></th><td><textarea name="sambutan" rows="4" class="large-text" placeholder="Kata sambutan singkat dari Camat (opsional)"><?php echo esc_textarea(camat_get('sambutan')); ?></textarea></td></tr>
            </table>

            <h2>Biodata</h2>
            <table class="form-table">
                <tr><th><label>Tempat, Tanggal Lahir</label></th><td><input type="text" name="ttl" class="regular-text" value="<?php echo esc_attr(camat_get('ttl')); ?>" placeholder="Demak, 17 Agustus 1975"></td></tr>
                <tr><th><label>Jenis Kelamin</label></th><td><input type="text" name="gender" class="regular-text" value="<?php echo esc_attr(camat_get('gender')); ?>" placeholder="Laki-laki"></td></tr>
                <tr><th><label>Agama</label></th><td><input type="text" name="agama" class="regular-text" value="<?php echo esc_attr(camat_get('agama')); ?>"></td></tr>
                <tr><th><label>NIP</label></th><td><input type="text" name="nip" class="regular-text" value="<?php echo esc_attr(camat_get('nip')); ?>"></td></tr>
                <tr><th><label>Pangkat / Golongan</label></th><td><input type="text" name="pangkat" class="regular-text" value="<?php echo esc_attr(camat_get('pangkat')); ?>" placeholder="Pembina Tk. I / IV.b"></td></tr>
                <tr><th><label>Alamat</label></th><td><input type="text" name="alamat" class="regular-text" value="<?php echo esc_attr(camat_get('alamat')); ?>"></td></tr>
            </table>

            <h2>Riwayat Pendidikan</h2>
            <table class="form-table">
                <tr><th><label>Daftar Pendidikan</label></th><td><textarea name="pendidikan" rows="6" class="large-text" placeholder="1 baris = 1 jenjang, format: Tahun | Jenjang - Nama Sekolah/Kampus&#10;Contoh:&#10;1994 | SMA Negeri 1 Demak&#10;1999 | S1 Ilmu Pemerintahan - Universitas Diponegoro&#10;2010 | S2 Magister Manajemen - Universitas Diponegoro"><?php echo esc_textarea(camat_get('pendidikan')); ?></textarea></td></tr>
            </table>

            <h2>Riwayat Tugas / Jabatan</h2>
            <table class="form-table">
                <tr><th><label>Daftar Riwayat Jabatan</label></th><td><textarea name="riwayat_tugas" rows="8" class="large-text" placeholder="1 baris = 1 riwayat, format: Tahun | Jabatan&#10;Contoh:&#10;2010 - 2014 | Kasi Pemerintahan Kecamatan Gubug&#10;2014 - 2018 | Sekretaris Kecamatan Karangawen&#10;2018 - 2022 | Camat Wonosalam&#10;2022 - Sekarang | Camat Kebonagung"><?php echo esc_textarea(camat_get('riwayat_tugas')); ?></textarea></td></tr>
            </table>

            <?php submit_button('Simpan Profil Camat'); ?>
        </form>
    </div>
    <?php
}

function camat_save_handler() {
    if (!isset($_POST['camat_nonce']) || !wp_verify_nonce($_POST['camat_nonce'], 'camat_save_nonce')) wp_die('Nonce tidak valid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');

    $text_fields = array('nama', 'jabatan', 'ttl', 'gender', 'agama', 'nip', 'pangkat', 'alamat');
    $textarea_fields = array('sambutan', 'pendidikan', 'riwayat_tugas');

    $data = array();
    foreach ($text_fields as $f) { $data[$f] = sanitize_text_field($_POST[$f] ?? ''); }
    foreach ($textarea_fields as $f) { $data[$f] = sanitize_textarea_field($_POST[$f] ?? ''); }
    $data['foto_id'] = intval($_POST['camat_foto_id'] ?? 0);

    update_option('camat_profil_settings', $data);
    wp_redirect(admin_url('options-general.php?page=profil-camat&updated=1'));
    exit;
}
add_action('admin_post_camat_save', 'camat_save_handler');

/* =========================================================================
   45. CSS Profil Camat (tema hijau)
   ========================================================================= */
function camat_css() {
    wp_enqueue_style('dashicons');
    ?>
    <style>
      .cm-wrap { max-width:1100px; width:100% !important; margin:40px auto !important; box-sizing:border-box; padding:0 20px; font-family:Arial,Helvetica,sans-serif; float:none !important; }

      .cm-header { display:grid; grid-template-columns:220px 1fr; gap:34px; background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:18px; padding:32px; color:#fff; align-items:center; margin-bottom:34px; }
      .cm-photo { width:100%; aspect-ratio:3/4; object-fit:cover; border-radius:12px; background:rgba(255,255,255,0.15); border:3px solid rgba(255,255,255,0.25); }
      .cm-nama { font-size:28px; font-weight:800; margin:0 0 6px; }
      .cm-jabatan { font-size:14px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#bff0d3; margin-bottom:16px; }
      .cm-sambutan { font-size:14px; line-height:1.7; opacity:0.95; font-style:italic; border-left:3px solid rgba(255,255,255,0.4); padding-left:14px; }

      .cm-section-title { display:flex; align-items:center; gap:10px; font-size:20px; font-weight:800; color:#123c24; margin:0 0 18px; }
      .cm-section-title .cm-icon-box { width:34px; height:34px; border-radius:8px; background:#eaf3ee; color:#1f7a4d; display:flex; align-items:center; justify-content:center; }

      .cm-biodata-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:14px 30px; margin-bottom:38px; }
      .cm-biodata-item { display:flex; justify-content:space-between; border-bottom:1px solid #eee; padding-bottom:10px; font-size:14px; }
      .cm-biodata-label { color:#6b7280; }
      .cm-biodata-value { color:#111827; font-weight:700; text-align:right; }

      .cm-timeline { margin-bottom:38px; }
      .cm-timeline-item { display:flex; gap:16px; }
      .cm-timeline-dot-wrap { display:flex; flex-direction:column; align-items:center; }
      .cm-timeline-dot { width:14px; height:14px; border-radius:50%; background:#1f7a4d; flex:0 0 auto; margin-top:4px; }
      .cm-timeline-line { width:2px; flex:1; background:#dcefe2; }
      .cm-timeline-item:last-child .cm-timeline-line { display:none; }
      .cm-timeline-content { padding-bottom:24px; }
      .cm-timeline-year { font-size:12px; font-weight:800; color:#1f7a4d; letter-spacing:0.5px; margin-bottom:4px; }
      .cm-timeline-text { font-size:15px; color:#1f2937; font-weight:600; }

      @media (max-width:700px) {
        .cm-header { grid-template-columns:1fr; text-align:center; }
        .cm-photo { max-width:160px; margin:0 auto; }
        .cm-sambutan { text-align:left; }
        .cm-biodata-grid { grid-template-columns:1fr; }
      }
    </style>
    <?php
}

/* =========================================================================
   46. SHORTCODE [profil_camat]
   Tampilkan semua data Camat: foto+nama+jabatan+sambutan, biodata,
   riwayat pendidikan (timeline), riwayat tugas (timeline).

   Cara pakai:
   [profil_camat]
   ========================================================================= */
function camat_parse_riwayat($raw) {
    $lines = array_filter(array_map('trim', explode("\n", $raw)));
    $items = array();
    foreach ($lines as $line) {
        if (strpos($line, '|') !== false) {
            list($tahun, $teks) = array_map('trim', explode('|', $line, 2));
        } else {
            $tahun = ''; $teks = $line;
        }
        $items[] = array('tahun' => $tahun, 'teks' => $teks);
    }
    return $items;
}

function profil_camat_shortcode_render() {
    ob_start();
    camat_css();

    $foto_id = camat_get('foto_id');
    $foto_url = ($foto_id && get_attached_file($foto_id)) ? wp_get_attachment_url($foto_id) : '';
    $nama = camat_get('nama');

    if (!$nama) {
        if (current_user_can('manage_options')) {
            return '<p style="text-align:center;color:#888;padding:30px;">Profil Camat belum diisi. Isi lewat <strong>Settings &rarr; Profil Camat</strong>.</p>';
        }
        return '';
    }

    $biodata = array(
        'Tempat, Tanggal Lahir' => camat_get('ttl'),
        'Jenis Kelamin'         => camat_get('gender'),
        'Agama'                 => camat_get('agama'),
        'NIP'                   => camat_get('nip'),
        'Pangkat / Golongan'    => camat_get('pangkat'),
        'Alamat'                => camat_get('alamat'),
    );
    $pendidikan = camat_parse_riwayat(camat_get('pendidikan'));
    $riwayat_tugas = camat_parse_riwayat(camat_get('riwayat_tugas'));
    ?>
    <div class="cm-wrap">
        <div class="cm-header">
            <?php if ($foto_url): ?>
                <img class="cm-photo" src="<?php echo esc_url($foto_url); ?>" alt="<?php echo esc_attr($nama); ?>">
            <?php else: ?>
                <div class="cm-photo"></div>
            <?php endif; ?>
            <div>
                <div class="cm-nama"><?php echo esc_html($nama); ?></div>
                <div class="cm-jabatan"><?php echo esc_html(camat_get('jabatan', 'Camat')); ?></div>
                <?php if (camat_get('sambutan')): ?><div class="cm-sambutan">&ldquo;<?php echo esc_html(camat_get('sambutan')); ?>&rdquo;</div><?php endif; ?>
            </div>
        </div>

        <?php if (array_filter($biodata)): ?>
        <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-id"></span> Biodata</div>
        <div class="cm-biodata-grid">
            <?php foreach ($biodata as $label => $value): if (!$value) continue; ?>
                <div class="cm-biodata-item"><span class="cm-biodata-label"><?php echo esc_html($label); ?></span><span class="cm-biodata-value"><?php echo esc_html($value); ?></span></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($pendidikan)): ?>
        <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-welcome-learn-more"></span> Riwayat Pendidikan</div>
        <div class="cm-timeline">
            <?php foreach ($pendidikan as $item): ?>
                <div class="cm-timeline-item">
                    <div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content">
                        <?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?>
                        <div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($riwayat_tugas)): ?>
        <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-portfolio"></span> Riwayat Tugas / Jabatan</div>
        <div class="cm-timeline">
            <?php foreach ($riwayat_tugas as $item): ?>
                <div class="cm-timeline-item">
                    <div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content">
                        <?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?>
                        <div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('profil_camat', 'profil_camat_shortcode_render');


/* =========================================================================
   46b. PROFIL SEKRETARIAT — Multi-Petugas (database tabel)
   Admin: Settings → Profil Sekretariat
   Shortcode: [profil_sekretariat]
   ========================================================================= */

/* --- Install tabel saat plugin aktif --- */
function petugas_sek_install() {
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_sekretariat';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        nama          VARCHAR(150)    NOT NULL DEFAULT '',
        jabatan       VARCHAR(150)    NOT NULL DEFAULT '',
        foto_id       BIGINT UNSIGNED NOT NULL DEFAULT 0,
        sambutan      TEXT            NOT NULL DEFAULT '',
        ttl           VARCHAR(100)    NOT NULL DEFAULT '',
        gender        VARCHAR(50)     NOT NULL DEFAULT '',
        agama         VARCHAR(50)     NOT NULL DEFAULT '',
        nip           VARCHAR(50)     NOT NULL DEFAULT '',
        pangkat       VARCHAR(100)    NOT NULL DEFAULT '',
        alamat        VARCHAR(255)    NOT NULL DEFAULT '',
        pendidikan    TEXT            NOT NULL DEFAULT '',
        riwayat_tugas TEXT            NOT NULL DEFAULT '',
        urutan        INT UNSIGNED    NOT NULL DEFAULT 0,
        PRIMARY KEY (id)
    ) $charset;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'petugas_sek_install');
add_action('init', function() {
    if (!get_option('petugas_sek_db_v1')) {
        petugas_sek_install();
        update_option('petugas_sek_db_v1', '1');
    }
});

/* --- Tentang Sekretariat (single option) --- */
function sek_tentang_get($key, $default = '') {
    $opt = get_option('sekretariat_tentang_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

/* --- Admin Menu --- */
add_action('admin_menu', function() {
    add_options_page('Profil Sekretariat', 'Profil Sekretariat', 'manage_options', 'profil-sekretariat', 'sekretariat_admin_page');
});

/* --- Enqueue Media --- */
add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'settings_page_profil-sekretariat') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery');
    wp_add_inline_script('jquery', "
    jQuery(function(\$){
        \$(document).on('click','.sek-pilih-foto',function(e){
            e.preventDefault();
            var btn=\$(this), input=btn.siblings('.sek-foto-id'), prev=btn.siblings('.sek-foto-preview');
            var frame=wp.media({title:'Pilih Foto Petugas',multiple:false,library:{type:'image'}});
            frame.on('select',function(){
                var att=frame.state().get('selection').first().toJSON();
                var thumb=(att.sizes&&att.sizes.thumbnail)?att.sizes.thumbnail.url:att.url;
                input.val(att.id);
                prev.html('<img src=\"'+thumb+'\" style=\"width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;\">');
            });
            frame.open();
        });
        \$(document).on('click','.sek-hapus-foto',function(e){
            e.preventDefault();
            var wrap=\$(this).closest('.sek-foto-wrap');
            wrap.find('.sek-foto-id').val('0');
            wrap.find('.sek-foto-preview').html('<em style=\"color:#888;\">Belum ada foto.</em>');
        });
    });
    ");
});

/* --- Admin Page --- */
function sekretariat_admin_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_sekretariat';
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    $action  = $_GET['aksi'] ?? '';
    $edit_id = intval($_GET['edit_id'] ?? 0);

    /* --- Sub-action: Hapus --- */
    if ($action === 'hapus' && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'sek_hapus_'.$edit_id)) {
        $wpdb->delete($table, array('id' => $edit_id));
        wp_redirect(admin_url('options-general.php?page=profil-sekretariat&updated=1'));
        exit;
    }

    $rows = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    $edit_row = $edit_id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $edit_id)) : null;
    ?>
    <div class="wrap">
        <h1>Profil Sekretariat</h1>
        <?php if ($updated): ?><div class="notice notice-success is-dismissible"><p>Data berhasil disimpan.</p></div><?php endif; ?>

        <!-- Tentang Sekretariat -->
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:20px 24px;margin:16px 0 28px;max-width:800px;">
            <h3 style="margin-top:0;color:#0d3320;">📝 Pengenalan Sekretariat</h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="sek_tentang_save">
                <?php wp_nonce_field('sek_tentang_nonce','sek_tentang_nonce_field'); ?>
                <table class="form-table" style="margin:0;">
                    <tr>
                        <th style="width:180px;">Tentang Sekretariat</th>
                        <td><textarea name="tentang" rows="4" class="large-text" placeholder="Jelaskan peran dan fungsi Sekretariat Kecamatan..."><?php echo esc_textarea(sek_tentang_get('tentang','Sekretariat Kecamatan merupakan unsur staf yang membantu Camat dalam penyusunan kebijakan, pengkoordinasian administratif terhadap pelaksanaan tugas perangkat kecamatan, serta pelayanan administratif.')); ?></textarea></td>
                    </tr>
                    <tr>
                        <th>Fungsi Utama</th>
                        <td><textarea name="fungsi" rows="4" class="large-text" placeholder="1 baris = 1 fungsi"><?php echo esc_textarea(sek_tentang_get('fungsi')); ?></textarea>
                        <p class="description">Satu baris = satu fungsi. Tampil sebagai daftar poin.</p></td>
                    </tr>
                </table>
                <p><button type="submit" class="button button-primary">Simpan Pengenalan</button></p>
            </form>
        </div>

        <!-- Form Tambah/Edit Petugas -->
        <div style="background:#fff;border:1px solid #ddd;border-radius:10px;padding:20px 24px;margin-bottom:28px;max-width:800px;">
            <h3 style="margin-top:0;color:#0d3320;"><?php echo $edit_row ? '✏️ Edit Petugas' : '➕ Tambah Petugas Baru'; ?></h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="sek_petugas_save">
                <input type="hidden" name="petugas_id" value="<?php echo esc_attr($edit_id); ?>">
                <?php wp_nonce_field('sek_petugas_nonce','sek_nonce_field'); ?>

                <?php
                $v = function($key) use ($edit_row) { return $edit_row ? esc_attr($edit_row->$key) : ''; };
                $foto_id = $edit_row ? intval($edit_row->foto_id) : 0;
                $thumb   = $foto_id ? wp_get_attachment_image_src($foto_id, 'thumbnail') : false;
                ?>

                <table class="form-table" style="margin:0;">
                    <tr>
                        <th style="width:180px;">Foto Petugas</th>
                        <td>
                            <div class="sek-foto-wrap">
                                <div class="sek-foto-preview" style="margin-bottom:8px;">
                                    <?php if ($thumb): ?>
                                        <img src="<?php echo esc_url($thumb[0]); ?>" style="width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;">
                                    <?php else: ?>
                                        <em style="color:#888;">Belum ada foto.</em>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="foto_id" class="sek-foto-id" value="<?php echo esc_attr($foto_id); ?>">
                                <button type="button" class="button sek-pilih-foto">Pilih Foto</button>
                                <?php if ($foto_id): ?><button type="button" class="button sek-hapus-foto" style="margin-left:6px;color:#b32d2e;">Hapus Foto</button><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <tr><th>Nama Lengkap &amp; Gelar</th><td><input type="text" name="nama" class="regular-text" value="<?php echo $v('nama'); ?>" placeholder="Contoh: Drs. Budi Santoso, M.Si."></td></tr>
                    <tr><th>Jabatan</th><td><input type="text" name="jabatan" class="regular-text" value="<?php echo $v('jabatan'); ?>" placeholder="Contoh: Kepala Sub Bagian Umum"></td></tr>
                    <tr><th>Sambutan / Motto</th><td><textarea name="sambutan" rows="2" class="large-text"><?php echo esc_textarea($edit_row->sambutan ?? ''); ?></textarea></td></tr>
                    <tr><th colspan="2"><hr style="margin:4px 0;"><em style="color:#888;font-size:12px;">Biodata</em></th></tr>
                    <tr><th>Tempat, Tanggal Lahir</th><td><input type="text" name="ttl" class="regular-text" value="<?php echo $v('ttl'); ?>" placeholder="Demak, 17 Agustus 1980"></td></tr>
                    <tr><th>Jenis Kelamin</th><td><input type="text" name="gender" class="regular-text" value="<?php echo $v('gender'); ?>" placeholder="Laki-laki / Perempuan"></td></tr>
                    <tr><th>Agama</th><td><input type="text" name="agama" class="regular-text" value="<?php echo $v('agama'); ?>"></td></tr>
                    <tr><th>NIP</th><td><input type="text" name="nip" class="regular-text" value="<?php echo $v('nip'); ?>"></td></tr>
                    <tr><th>Pangkat / Golongan</th><td><input type="text" name="pangkat" class="regular-text" value="<?php echo $v('pangkat'); ?>" placeholder="Penata / III.c"></td></tr>
                    <tr><th>Alamat</th><td><input type="text" name="alamat" class="regular-text" value="<?php echo $v('alamat'); ?>"></td></tr>
                    <tr><th colspan="2"><hr style="margin:4px 0;"><em style="color:#888;font-size:12px;">Riwayat</em></th></tr>
                    <tr><th>Riwayat Pendidikan</th><td>
                        <textarea name="pendidikan" rows="4" class="large-text" placeholder="Tahun | Jenjang - Nama Sekolah/Kampus"><?php echo esc_textarea($edit_row->pendidikan ?? ''); ?></textarea>
                        <p class="description">Format: <code>1999 | S1 Administrasi Negara - UNDIP</code></p>
                    </td></tr>
                    <tr><th>Riwayat Jabatan</th><td>
                        <textarea name="riwayat_tugas" rows="4" class="large-text" placeholder="Tahun | Jabatan"><?php echo esc_textarea($edit_row->riwayat_tugas ?? ''); ?></textarea>
                        <p class="description">Format: <code>2018 - Sekarang | Kepala Sub Bagian Umum</code></p>
                    </td></tr>
                    <tr><th>Urutan Tampil</th><td><input type="number" name="urutan" value="<?php echo $v('urutan') ?: '0'; ?>" style="width:80px;"></td></tr>
                </table>
                <p>
                    <button type="submit" class="button button-primary button-large"><?php echo $edit_row ? 'Update Petugas' : 'Tambah Petugas'; ?></button>
                    <?php if ($edit_row): ?><a href="<?php echo admin_url('options-general.php?page=profil-sekretariat'); ?>" class="button" style="margin-left:8px;">Batal</a><?php endif; ?>
                </p>
            </form>
        </div>

        <!-- Daftar Petugas -->
        <h3>Daftar Petugas Sekretariat (<?php echo count($rows); ?> petugas)</h3>
        <?php if (empty($rows)): ?>
            <p style="color:#888;">Belum ada petugas. Tambahkan melalui form di atas.</p>
        <?php else: ?>
        <table class="wp-list-table widefat fixed striped" style="max-width:900px;">
            <thead><tr>
                <th style="width:60px;">No</th>
                <th style="width:80px;">Foto</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th style="width:60px;">Urutan</th>
                <th style="width:160px;">Aksi</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $row):
                $ft = $row->foto_id ? wp_get_attachment_image_src($row->foto_id, 'thumbnail') : false;
            ?>
            <tr>
                <td><?php echo $i+1; ?></td>
                <td><?php if ($ft): ?><img src="<?php echo esc_url($ft[0]); ?>" style="width:44px;height:54px;object-fit:cover;border-radius:4px;"><?php else: ?>—<?php endif; ?></td>
                <td><strong><?php echo esc_html($row->nama); ?></strong></td>
                <td><?php echo esc_html($row->jabatan); ?></td>
                <td><?php echo esc_html($row->urutan); ?></td>
                <td>
                    <a href="<?php echo admin_url('options-general.php?page=profil-sekretariat&edit_id='.$row->id); ?>" class="button button-small">Edit</a>
                    <a href="<?php echo wp_nonce_url(admin_url('options-general.php?page=profil-sekretariat&aksi=hapus&edit_id='.$row->id), 'sek_hapus_'.$row->id); ?>" class="button button-small" style="color:#b32d2e;" onclick="return confirm('Hapus petugas ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php
}

/* --- Save Tentang --- */
add_action('admin_post_sek_tentang_save', function() {
    if (!wp_verify_nonce($_POST['sek_tentang_nonce_field'] ?? '', 'sek_tentang_nonce')) wp_die('Nonce invalid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');
    update_option('sekretariat_tentang_settings', array(
        'tentang' => sanitize_textarea_field($_POST['tentang'] ?? ''),
        'fungsi'  => sanitize_textarea_field($_POST['fungsi']  ?? ''),
    ));
    wp_redirect(admin_url('options-general.php?page=profil-sekretariat&updated=1'));
    exit;
});

/* --- Save Petugas (tambah/edit) --- */
add_action('admin_post_sek_petugas_save', function() {
    if (!wp_verify_nonce($_POST['sek_nonce_field'] ?? '', 'sek_petugas_nonce')) wp_die('Nonce invalid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');
    global $wpdb;
    $table = $wpdb->prefix . 'petugas_sekretariat';
    $data  = array(
        'nama'          => sanitize_text_field($_POST['nama']     ?? ''),
        'jabatan'       => sanitize_text_field($_POST['jabatan']  ?? ''),
        'foto_id'       => intval($_POST['foto_id']               ?? 0),
        'sambutan'      => sanitize_textarea_field($_POST['sambutan']     ?? ''),
        'ttl'           => sanitize_text_field($_POST['ttl']      ?? ''),
        'gender'        => sanitize_text_field($_POST['gender']   ?? ''),
        'agama'         => sanitize_text_field($_POST['agama']    ?? ''),
        'nip'           => sanitize_text_field($_POST['nip']      ?? ''),
        'pangkat'       => sanitize_text_field($_POST['pangkat']  ?? ''),
        'alamat'        => sanitize_text_field($_POST['alamat']   ?? ''),
        'pendidikan'    => sanitize_textarea_field($_POST['pendidikan']    ?? ''),
        'riwayat_tugas' => sanitize_textarea_field($_POST['riwayat_tugas'] ?? ''),
        'urutan'        => intval($_POST['urutan'] ?? 0),
    );
    $id = intval($_POST['petugas_id'] ?? 0);
    if ($id > 0) $wpdb->update($table, $data, array('id' => $id));
    else         $wpdb->insert($table, $data);
    wp_redirect(admin_url('options-general.php?page=profil-sekretariat&updated=1'));
    exit;
});

/* --- Shortcode [profil_sekretariat] --- */
add_shortcode('profil_sekretariat', function() {
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_sekretariat';
    $rows    = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    $tentang = sek_tentang_get('tentang');
    $fungsi_list = array_filter(array_map('trim', explode("\n", sek_tentang_get('fungsi'))));

    ob_start();
    camat_css();
    ?>
    <div class="cm-wrap">
        <?php if ($tentang || !empty($fungsi_list)): ?>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:28px 32px;margin-bottom:36px;">
            <div class="cm-section-title" style="margin-bottom:14px;">
                <span class="cm-icon-box dashicons dashicons-building"></span> Tentang Sekretariat Kecamatan
            </div>
            <?php if ($tentang): ?><p style="font-size:14px;line-height:1.8;color:#374151;margin:0 0 16px;"><?php echo nl2br(esc_html($tentang)); ?></p><?php endif; ?>
            <?php if (!empty($fungsi_list)): ?>
            <strong style="font-size:13px;color:#0d3320;display:block;margin-bottom:8px;">Fungsi Utama:</strong>
            <ul style="margin:0;padding-left:20px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:6px;">
                <?php foreach ($fungsi_list as $f): ?><li style="font-size:13px;color:#374151;line-height:1.6;"><?php echo esc_html($f); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($rows)): ?>
            <?php if (current_user_can('manage_options')): ?><p style="color:#888;text-align:center;padding:20px;">Belum ada petugas. Tambah lewat <strong>Settings → Profil Sekretariat</strong>.</p><?php endif; ?>
        <?php else: ?>
            <?php foreach ($rows as $row):
                $foto_url = $row->foto_id ? wp_get_attachment_url($row->foto_id) : '';
                $biodata  = array(
                    'Tempat, Tanggal Lahir' => $row->ttl,
                    'Jenis Kelamin'         => $row->gender,
                    'Agama'                 => $row->agama,
                    'NIP'                   => $row->nip,
                    'Pangkat / Golongan'    => $row->pangkat,
                    'Alamat'                => $row->alamat,
                );
                $pendidikan    = camat_parse_riwayat($row->pendidikan);
                $riwayat_tugas = camat_parse_riwayat($row->riwayat_tugas);
            ?>
            <div style="margin-bottom:48px;border-bottom:2px solid #f0fdf4;padding-bottom:40px;">
                <div class="cm-header">
                    <?php if ($foto_url): ?>
                        <img class="cm-photo" src="<?php echo esc_url($foto_url); ?>" alt="<?php echo esc_attr($row->nama); ?>">
                    <?php else: ?>
                        <div class="cm-photo" style="display:flex;align-items:center;justify-content:center;font-size:60px;background:rgba(255,255,255,.15);">👤</div>
                    <?php endif; ?>
                    <div>
                        <div class="cm-nama"><?php echo esc_html($row->nama); ?></div>
                        <div class="cm-jabatan"><?php echo esc_html($row->jabatan); ?></div>
                        <?php if ($row->sambutan): ?><div class="cm-sambutan">&ldquo;<?php echo esc_html($row->sambutan); ?>&rdquo;</div><?php endif; ?>
                    </div>
                </div>
                <?php if (array_filter($biodata)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-id"></span> Biodata</div>
                <div class="cm-biodata-grid">
                    <?php foreach ($biodata as $label => $val): if (!$val) continue; ?>
                        <div class="cm-biodata-item"><span class="cm-biodata-label"><?php echo esc_html($label); ?></span><span class="cm-biodata-value"><?php echo esc_html($val); ?></span></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($pendidikan)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-welcome-learn-more"></span> Riwayat Pendidikan</div>
                <div class="cm-timeline"><?php foreach ($pendidikan as $item): ?>
                    <div class="cm-timeline-item"><div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content"><?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?><div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div></div></div>
                <?php endforeach; ?></div>
                <?php endif; ?>
                <?php if (!empty($riwayat_tugas)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-portfolio"></span> Riwayat Jabatan</div>
                <div class="cm-timeline"><?php foreach ($riwayat_tugas as $item): ?>
                    <div class="cm-timeline-item"><div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content"><?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?><div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div></div></div>
                <?php endforeach; ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
});

/* =========================================================================
   46c. PROFIL BENDAHARA — Multi-Petugas (database tabel)
   Admin: Settings → Profil Bendahara
   Shortcode: [profil_bendahara]
   ========================================================================= */

function petugas_ben_install() {
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_bendahara';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        nama          VARCHAR(150)    NOT NULL DEFAULT '',
        jabatan       VARCHAR(150)    NOT NULL DEFAULT '',
        foto_id       BIGINT UNSIGNED NOT NULL DEFAULT 0,
        sambutan      TEXT            NOT NULL DEFAULT '',
        ttl           VARCHAR(100)    NOT NULL DEFAULT '',
        gender        VARCHAR(50)     NOT NULL DEFAULT '',
        agama         VARCHAR(50)     NOT NULL DEFAULT '',
        nip           VARCHAR(50)     NOT NULL DEFAULT '',
        pangkat       VARCHAR(100)    NOT NULL DEFAULT '',
        alamat        VARCHAR(255)    NOT NULL DEFAULT '',
        pendidikan    TEXT            NOT NULL DEFAULT '',
        riwayat_tugas TEXT            NOT NULL DEFAULT '',
        urutan        INT UNSIGNED    NOT NULL DEFAULT 0,
        PRIMARY KEY (id)
    ) $charset;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'petugas_ben_install');
add_action('init', function() {
    if (!get_option('petugas_ben_db_v1')) {
        petugas_ben_install();
        update_option('petugas_ben_db_v1', '1');
    }
});

function ben_tentang_get($key, $default = '') {
    $opt = get_option('bendahara_tentang_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

add_action('admin_menu', function() {
    add_options_page('Profil Bendahara', 'Profil Bendahara', 'manage_options', 'profil-bendahara', 'bendahara_admin_page');
});

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'settings_page_profil-bendahara') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery');
    wp_add_inline_script('jquery', "
    jQuery(function(\$){
        \$(document).on('click','.ben-pilih-foto',function(e){
            e.preventDefault();
            var btn=\$(this), input=btn.siblings('.ben-foto-id'), prev=btn.siblings('.ben-foto-preview');
            var frame=wp.media({title:'Pilih Foto Petugas',multiple:false,library:{type:'image'}});
            frame.on('select',function(){
                var att=frame.state().get('selection').first().toJSON();
                var thumb=(att.sizes&&att.sizes.thumbnail)?att.sizes.thumbnail.url:att.url;
                input.val(att.id);
                prev.html('<img src=\"'+thumb+'\" style=\"width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;\">');
            });
            frame.open();
        });
        \$(document).on('click','.ben-hapus-foto',function(e){
            e.preventDefault();
            var wrap=\$(this).closest('.ben-foto-wrap');
            wrap.find('.ben-foto-id').val('0');
            wrap.find('.ben-foto-preview').html('<em style=\"color:#888;\">Belum ada foto.</em>');
        });
    });
    ");
});

function bendahara_admin_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_bendahara';
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    $action  = $_GET['aksi'] ?? '';
    $edit_id = intval($_GET['edit_id'] ?? 0);

    if ($action === 'hapus' && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'ben_hapus_'.$edit_id)) {
        $wpdb->delete($table, array('id' => $edit_id));
        wp_redirect(admin_url('options-general.php?page=profil-bendahara&updated=1'));
        exit;
    }

    $rows     = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    $edit_row = $edit_id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $edit_id)) : null;
    ?>
    <div class="wrap">
        <h1>Profil Bendahara</h1>
        <?php if ($updated): ?><div class="notice notice-success is-dismissible"><p>Data berhasil disimpan.</p></div><?php endif; ?>

        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:20px 24px;margin:16px 0 28px;max-width:800px;">
            <h3 style="margin-top:0;color:#0d3320;">📝 Pengenalan Bendahara</h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="ben_tentang_save">
                <?php wp_nonce_field('ben_tentang_nonce','ben_tentang_nonce_field'); ?>
                <table class="form-table" style="margin:0;">
                    <tr>
                        <th style="width:180px;">Tentang Bendahara</th>
                        <td><textarea name="tentang" rows="4" class="large-text" placeholder="Jelaskan peran dan fungsi Bendahara Kecamatan..."><?php echo esc_textarea(ben_tentang_get('tentang','Bendahara Kecamatan bertugas mengelola keuangan daerah di lingkungan kecamatan, meliputi penerimaan, penyimpanan, pembayaran, penatausahaan, dan pertanggungjawaban keuangan.')); ?></textarea></td>
                    </tr>
                    <tr>
                        <th>Tugas Pokok</th>
                        <td><textarea name="tugas" rows="4" class="large-text" placeholder="1 baris = 1 tugas"><?php echo esc_textarea(ben_tentang_get('tugas')); ?></textarea>
                        <p class="description">Satu baris = satu tugas. Tampil sebagai daftar poin.</p></td>
                    </tr>
                </table>
                <p><button type="submit" class="button button-primary">Simpan Pengenalan</button></p>
            </form>
        </div>

        <div style="background:#fff;border:1px solid #ddd;border-radius:10px;padding:20px 24px;margin-bottom:28px;max-width:800px;">
            <h3 style="margin-top:0;color:#0d3320;"><?php echo $edit_row ? '✏️ Edit Petugas' : '➕ Tambah Petugas Baru'; ?></h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="ben_petugas_save">
                <input type="hidden" name="petugas_id" value="<?php echo esc_attr($edit_id); ?>">
                <?php wp_nonce_field('ben_petugas_nonce','ben_nonce_field'); ?>
                <?php
                $v = function($key) use ($edit_row) { return $edit_row ? esc_attr($edit_row->$key) : ''; };
                $foto_id = $edit_row ? intval($edit_row->foto_id) : 0;
                $thumb   = $foto_id ? wp_get_attachment_image_src($foto_id, 'thumbnail') : false;
                ?>
                <table class="form-table" style="margin:0;">
                    <tr>
                        <th style="width:180px;">Foto Petugas</th>
                        <td>
                            <div class="ben-foto-wrap">
                                <div class="ben-foto-preview" style="margin-bottom:8px;">
                                    <?php if ($thumb): ?>
                                        <img src="<?php echo esc_url($thumb[0]); ?>" style="width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;">
                                    <?php else: ?>
                                        <em style="color:#888;">Belum ada foto.</em>
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="foto_id" class="ben-foto-id" value="<?php echo esc_attr($foto_id); ?>">
                                <button type="button" class="button ben-pilih-foto">Pilih Foto</button>
                                <?php if ($foto_id): ?><button type="button" class="button ben-hapus-foto" style="margin-left:6px;color:#b32d2e;">Hapus Foto</button><?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <tr><th>Nama Lengkap &amp; Gelar</th><td><input type="text" name="nama" class="regular-text" value="<?php echo $v('nama'); ?>" placeholder="Contoh: Sri Wahyuni, S.E."></td></tr>
                    <tr><th>Jabatan</th><td><input type="text" name="jabatan" class="regular-text" value="<?php echo $v('jabatan'); ?>" placeholder="Contoh: Bendahara Pengeluaran"></td></tr>
                    <tr><th>Sambutan / Motto</th><td><textarea name="sambutan" rows="2" class="large-text"><?php echo esc_textarea($edit_row->sambutan ?? ''); ?></textarea></td></tr>
                    <tr><th colspan="2"><hr style="margin:4px 0;"><em style="color:#888;font-size:12px;">Biodata</em></th></tr>
                    <tr><th>Tempat, Tanggal Lahir</th><td><input type="text" name="ttl" class="regular-text" value="<?php echo $v('ttl'); ?>" placeholder="Demak, 1 Januari 1985"></td></tr>
                    <tr><th>Jenis Kelamin</th><td><input type="text" name="gender" class="regular-text" value="<?php echo $v('gender'); ?>" placeholder="Laki-laki / Perempuan"></td></tr>
                    <tr><th>Agama</th><td><input type="text" name="agama" class="regular-text" value="<?php echo $v('agama'); ?>"></td></tr>
                    <tr><th>NIP</th><td><input type="text" name="nip" class="regular-text" value="<?php echo $v('nip'); ?>"></td></tr>
                    <tr><th>Pangkat / Golongan</th><td><input type="text" name="pangkat" class="regular-text" value="<?php echo $v('pangkat'); ?>" placeholder="Penata / III.c"></td></tr>
                    <tr><th>Alamat</th><td><input type="text" name="alamat" class="regular-text" value="<?php echo $v('alamat'); ?>"></td></tr>
                    <tr><th colspan="2"><hr style="margin:4px 0;"><em style="color:#888;font-size:12px;">Riwayat</em></th></tr>
                    <tr><th>Riwayat Pendidikan</th><td>
                        <textarea name="pendidikan" rows="4" class="large-text" placeholder="Tahun | Jenjang - Nama Sekolah/Kampus"><?php echo esc_textarea($edit_row->pendidikan ?? ''); ?></textarea>
                        <p class="description">Format: <code>2002 | S1 Akuntansi - UNNES</code></p>
                    </td></tr>
                    <tr><th>Riwayat Jabatan</th><td>
                        <textarea name="riwayat_tugas" rows="4" class="large-text" placeholder="Tahun | Jabatan"><?php echo esc_textarea($edit_row->riwayat_tugas ?? ''); ?></textarea>
                        <p class="description">Format: <code>2015 - Sekarang | Bendahara Pengeluaran Kec. Kebonagung</code></p>
                    </td></tr>
                    <tr><th>Urutan Tampil</th><td><input type="number" name="urutan" value="<?php echo $v('urutan') ?: '0'; ?>" style="width:80px;"></td></tr>
                </table>
                <p>
                    <button type="submit" class="button button-primary button-large"><?php echo $edit_row ? 'Update Petugas' : 'Tambah Petugas'; ?></button>
                    <?php if ($edit_row): ?><a href="<?php echo admin_url('options-general.php?page=profil-bendahara'); ?>" class="button" style="margin-left:8px;">Batal</a><?php endif; ?>
                </p>
            </form>
        </div>

        <h3>Daftar Petugas Bendahara (<?php echo count($rows); ?> petugas)</h3>
        <?php if (empty($rows)): ?>
            <p style="color:#888;">Belum ada petugas. Tambahkan melalui form di atas.</p>
        <?php else: ?>
        <table class="wp-list-table widefat fixed striped" style="max-width:900px;">
            <thead><tr>
                <th style="width:60px;">No</th>
                <th style="width:80px;">Foto</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th style="width:60px;">Urutan</th>
                <th style="width:160px;">Aksi</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $i => $row):
                $ft = $row->foto_id ? wp_get_attachment_image_src($row->foto_id, 'thumbnail') : false;
            ?>
            <tr>
                <td><?php echo $i+1; ?></td>
                <td><?php if ($ft): ?><img src="<?php echo esc_url($ft[0]); ?>" style="width:44px;height:54px;object-fit:cover;border-radius:4px;"><?php else: ?>—<?php endif; ?></td>
                <td><strong><?php echo esc_html($row->nama); ?></strong></td>
                <td><?php echo esc_html($row->jabatan); ?></td>
                <td><?php echo esc_html($row->urutan); ?></td>
                <td>
                    <a href="<?php echo admin_url('options-general.php?page=profil-bendahara&edit_id='.$row->id); ?>" class="button button-small">Edit</a>
                    <a href="<?php echo wp_nonce_url(admin_url('options-general.php?page=profil-bendahara&aksi=hapus&edit_id='.$row->id), 'ben_hapus_'.$row->id); ?>" class="button button-small" style="color:#b32d2e;" onclick="return confirm('Hapus petugas ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php
}

add_action('admin_post_ben_tentang_save', function() {
    if (!wp_verify_nonce($_POST['ben_tentang_nonce_field'] ?? '', 'ben_tentang_nonce')) wp_die('Nonce invalid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');
    update_option('bendahara_tentang_settings', array(
        'tentang' => sanitize_textarea_field($_POST['tentang'] ?? ''),
        'tugas'   => sanitize_textarea_field($_POST['tugas']   ?? ''),
    ));
    wp_redirect(admin_url('options-general.php?page=profil-bendahara&updated=1'));
    exit;
});

add_action('admin_post_ben_petugas_save', function() {
    if (!wp_verify_nonce($_POST['ben_nonce_field'] ?? '', 'ben_petugas_nonce')) wp_die('Nonce invalid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');
    global $wpdb;
    $table = $wpdb->prefix . 'petugas_bendahara';
    $data  = array(
        'nama'          => sanitize_text_field($_POST['nama']     ?? ''),
        'jabatan'       => sanitize_text_field($_POST['jabatan']  ?? ''),
        'foto_id'       => intval($_POST['foto_id']               ?? 0),
        'sambutan'      => sanitize_textarea_field($_POST['sambutan']     ?? ''),
        'ttl'           => sanitize_text_field($_POST['ttl']      ?? ''),
        'gender'        => sanitize_text_field($_POST['gender']   ?? ''),
        'agama'         => sanitize_text_field($_POST['agama']    ?? ''),
        'nip'           => sanitize_text_field($_POST['nip']      ?? ''),
        'pangkat'       => sanitize_text_field($_POST['pangkat']  ?? ''),
        'alamat'        => sanitize_text_field($_POST['alamat']   ?? ''),
        'pendidikan'    => sanitize_textarea_field($_POST['pendidikan']    ?? ''),
        'riwayat_tugas' => sanitize_textarea_field($_POST['riwayat_tugas'] ?? ''),
        'urutan'        => intval($_POST['urutan'] ?? 0),
    );
    $id = intval($_POST['petugas_id'] ?? 0);
    if ($id > 0) $wpdb->update($table, $data, array('id' => $id));
    else         $wpdb->insert($table, $data);
    wp_redirect(admin_url('options-general.php?page=profil-bendahara&updated=1'));
    exit;
});

add_shortcode('profil_bendahara', function() {
    global $wpdb;
    $table   = $wpdb->prefix . 'petugas_bendahara';
    $rows    = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    $tentang = ben_tentang_get('tentang');
    $tugas_list = array_filter(array_map('trim', explode("\n", ben_tentang_get('tugas'))));

    ob_start();
    camat_css();
    ?>
    <div class="cm-wrap">
        <?php if ($tentang || !empty($tugas_list)): ?>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:14px;padding:28px 32px;margin-bottom:36px;">
            <div class="cm-section-title" style="margin-bottom:14px;">
                <span class="cm-icon-box dashicons dashicons-money-alt"></span> Tentang Bendahara Kecamatan
            </div>
            <?php if ($tentang): ?><p style="font-size:14px;line-height:1.8;color:#374151;margin:0 0 16px;"><?php echo nl2br(esc_html($tentang)); ?></p><?php endif; ?>
            <?php if (!empty($tugas_list)): ?>
            <strong style="font-size:13px;color:#0d3320;display:block;margin-bottom:8px;">Tugas Pokok:</strong>
            <ul style="margin:0;padding-left:20px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:6px;">
                <?php foreach ($tugas_list as $t): ?><li style="font-size:13px;color:#374151;line-height:1.6;"><?php echo esc_html($t); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($rows)): ?>
            <?php if (current_user_can('manage_options')): ?><p style="color:#888;text-align:center;padding:20px;">Belum ada petugas. Tambah lewat <strong>Settings → Profil Bendahara</strong>.</p><?php endif; ?>
        <?php else: ?>
            <?php foreach ($rows as $row):
                $foto_url = $row->foto_id ? wp_get_attachment_url($row->foto_id) : '';
                $biodata  = array(
                    'Tempat, Tanggal Lahir' => $row->ttl,
                    'Jenis Kelamin'         => $row->gender,
                    'Agama'                 => $row->agama,
                    'NIP'                   => $row->nip,
                    'Pangkat / Golongan'    => $row->pangkat,
                    'Alamat'                => $row->alamat,
                );
                $pendidikan    = camat_parse_riwayat($row->pendidikan);
                $riwayat_tugas = camat_parse_riwayat($row->riwayat_tugas);
            ?>
            <div style="margin-bottom:48px;border-bottom:2px solid #f0fdf4;padding-bottom:40px;">
                <div class="cm-header">
                    <?php if ($foto_url): ?>
                        <img class="cm-photo" src="<?php echo esc_url($foto_url); ?>" alt="<?php echo esc_attr($row->nama); ?>">
                    <?php else: ?>
                        <div class="cm-photo" style="display:flex;align-items:center;justify-content:center;font-size:60px;background:rgba(255,255,255,.15);">👤</div>
                    <?php endif; ?>
                    <div>
                        <div class="cm-nama"><?php echo esc_html($row->nama); ?></div>
                        <div class="cm-jabatan"><?php echo esc_html($row->jabatan); ?></div>
                        <?php if ($row->sambutan): ?><div class="cm-sambutan">&ldquo;<?php echo esc_html($row->sambutan); ?>&rdquo;</div><?php endif; ?>
                    </div>
                </div>
                <?php if (array_filter($biodata)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-id"></span> Biodata</div>
                <div class="cm-biodata-grid">
                    <?php foreach ($biodata as $label => $val): if (!$val) continue; ?>
                        <div class="cm-biodata-item"><span class="cm-biodata-label"><?php echo esc_html($label); ?></span><span class="cm-biodata-value"><?php echo esc_html($val); ?></span></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($pendidikan)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-welcome-learn-more"></span> Riwayat Pendidikan</div>
                <div class="cm-timeline"><?php foreach ($pendidikan as $item): ?>
                    <div class="cm-timeline-item"><div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content"><?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?><div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div></div></div>
                <?php endforeach; ?></div>
                <?php endif; ?>
                <?php if (!empty($riwayat_tugas)): ?>
                <div class="cm-section-title"><span class="cm-icon-box dashicons dashicons-portfolio"></span> Riwayat Jabatan</div>
                <div class="cm-timeline"><?php foreach ($riwayat_tugas as $item): ?>
                    <div class="cm-timeline-item"><div class="cm-timeline-dot-wrap"><div class="cm-timeline-dot"></div><div class="cm-timeline-line"></div></div>
                    <div class="cm-timeline-content"><?php if ($item['tahun']): ?><div class="cm-timeline-year"><?php echo esc_html($item['tahun']); ?></div><?php endif; ?><div class="cm-timeline-text"><?php echo esc_html($item['teks']); ?></div></div></div>
                <?php endforeach; ?></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
});

/* =========================================================================
   47. PENGATURAN PPID PEMBANTU (Settings > PPID Pembantu)
   Untuk data "tunggal": Judul/Deskripsi Hero, Tentang PPID, Dasar
   Hukum, Status, Tugas PPID (per baris), dan Foto Bagan Struktur
   Organisasi (upload gambar langsung, bukan diagram interaktif).
   ========================================================================= */
function ppid_add_settings_page() {
    add_options_page('PPID Pembantu', 'PPID Pembantu', 'manage_options', 'ppid-pembantu', 'ppid_settings_page_html');
}
add_action('admin_menu', 'ppid_add_settings_page');

function ppid_get($key, $default = '') {
    $opt = get_option('ppid_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

function ppid_admin_enqueue($hook) {
    if ($hook === 'settings_page_ppid-pembantu') {
        wp_enqueue_media();
        wp_enqueue_script('jquery');
        $inline_js = "
        jQuery(function(\$){
            var frame;
            \$('#ppid-pilih-bagan').on('click', function(e){
                e.preventDefault();
                frame = wp.media({ title: 'Pilih Foto Bagan Struktur Organisasi', multiple: false, library: { type: 'image' } });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    \$('#ppid_bagan_id').val(att.id);
                    var thumb = (att.sizes && att.sizes.medium) ? att.sizes.medium.url : att.url;
                    \$('#ppid-bagan-preview').html('<img src=\"'+thumb+'\" style=\"max-width:320px;border-radius:8px;border:1px solid #ccc;\">');
                });
                frame.open();
            });
        });
        ";
        wp_add_inline_script('jquery', $inline_js);
    }

    // Untuk edit screen CPT ppid_dokumen: pemilih file PDF
    global $post_type;
    if ($post_type === 'ppid_dokumen' && in_array($hook, array('post.php', 'post-new.php'), true)) {
        wp_enqueue_media();
        wp_enqueue_script('jquery');
        $inline_js2 = "
        jQuery(function(\$){
            var frame2;
            \$('#ppiddok-pilih-pdf').on('click', function(e){
                e.preventDefault();
                frame2 = wp.media({ title: 'Pilih File PDF Dokumen', multiple: false, library: { type: 'application/pdf' }, button: { text: 'Gunakan File Ini' } });
                frame2.on('select', function(){
                    var att = frame2.state().get('selection').first().toJSON();
                    \$('#ppiddok_pdf_id').val(att.id);
                    var filename = att.filename ? att.filename : att.url.split('/').pop();
                    \$('#ppiddok-pdf-preview').html('<span class=\"dashicons dashicons-media-document\"></span> <a href=\"'+att.url+'\" target=\"_blank\">'+filename+'</a>');
                });
                frame2.open();
            });
        });
        ";
        wp_add_inline_script('jquery', $inline_js2);
    }
}
add_action('admin_enqueue_scripts', 'ppid_admin_enqueue');

function ppid_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    $bagan_id = ppid_get('bagan_id');
    ?>
    <div class="wrap">
        <h1>PPID Pembantu</h1>
        <?php if ($updated): ?><div class="notice notice-success"><p>Pengaturan tersimpan.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="ppid_save">
            <?php wp_nonce_field('ppid_save_nonce', 'ppid_nonce'); ?>

            <h2>Hero / Banner Atas</h2>
            <table class="form-table">
                <tr><th><label>Judul</label></th><td><input type="text" name="hero_judul" class="regular-text" value="<?php echo esc_attr(ppid_get('hero_judul', 'PPID Pembantu')); ?>"></td></tr>
                <tr><th><label>Deskripsi</label></th><td><textarea name="hero_desc" rows="3" class="large-text"><?php echo esc_textarea(ppid_get('hero_desc')); ?></textarea></td></tr>
            </table>

            <h2>Profil PPID</h2>
            <table class="form-table">
                <tr><th><label>Tentang PPID</label></th><td><textarea name="tentang" rows="6" class="large-text"><?php echo esc_textarea(ppid_get('tentang')); ?></textarea></td></tr>
                <tr><th><label>Dasar Hukum</label></th><td><input type="text" name="dasar_hukum" class="large-text" value="<?php echo esc_attr(ppid_get('dasar_hukum')); ?>" placeholder="UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik"></td></tr>
                <tr><th><label>Status</label></th><td><input type="text" name="status" class="large-text" value="<?php echo esc_attr(ppid_get('status')); ?>" placeholder="PPID Pembantu Aktif - Kecamatan Kebonagung, Kabupaten Demak"></td></tr>
            </table>

            <h2>Tugas PPID</h2>
            <table class="form-table">
                <tr><th><label>Daftar Tugas</label></th><td><textarea name="tugas" rows="8" class="large-text" placeholder="1 baris = 1 tugas"><?php echo esc_textarea(ppid_get('tugas')); ?></textarea></td></tr>
            </table>

            <h2>Struktur Organisasi</h2>
            <table class="form-table">
                <tr>
                    <th><label>Foto Bagan Struktur</label></th>
                    <td>
                        <div id="ppid-bagan-preview" style="margin-bottom:8px;">
                            <?php if ($bagan_id && get_attached_file($bagan_id)): $thumb = wp_get_attachment_image_src($bagan_id, 'medium'); ?>
                                <img src="<?php echo esc_url($thumb[0]); ?>" style="max-width:320px;border-radius:8px;border:1px solid #ccc;">
                            <?php else: ?>
                                <em style="color:#888;">Belum ada foto bagan.</em>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="ppid_bagan_id" id="ppid_bagan_id" value="<?php echo esc_attr($bagan_id); ?>">
                        <button type="button" class="button" id="ppid-pilih-bagan">Pilih Foto Bagan</button>
                        <p class="description">Upload foto/screenshot bagan struktur organisasi PPID Pembantu (bukan diagram otomatis).</p>
                    </td>
                </tr>
            </table>

            <?php submit_button('Simpan Pengaturan PPID'); ?>
        </form>

        <hr>
        <p>Untuk kelola <strong>Dokumen PPID</strong> (Surat Keputusan, dll), buka menu <a href="<?php echo esc_url(admin_url('edit.php?post_type=ppid_dokumen')); ?>"><strong>Dokumen PPID</strong></a> di sidebar.</p>
    </div>
    <?php
}

function ppid_save_handler() {
    if (!isset($_POST['ppid_nonce']) || !wp_verify_nonce($_POST['ppid_nonce'], 'ppid_save_nonce')) wp_die('Nonce tidak valid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');

    $text_fields = array('hero_judul', 'dasar_hukum', 'status');
    $textarea_fields = array('hero_desc', 'tentang', 'tugas');

    $data = array();
    foreach ($text_fields as $f) { $data[$f] = sanitize_text_field($_POST[$f] ?? ''); }
    foreach ($textarea_fields as $f) { $data[$f] = sanitize_textarea_field($_POST[$f] ?? ''); }
    $data['bagan_id'] = intval($_POST['ppid_bagan_id'] ?? 0);

    update_option('ppid_settings', $data);
    wp_redirect(admin_url('options-general.php?page=ppid-pembantu&updated=1'));
    exit;
}
add_action('admin_post_ppid_save', 'ppid_save_handler');

/* =========================================================================
   48. CUSTOM POST TYPE "Dokumen PPID"
   Daftar dokumen (Surat Keputusan, dll): Nama, Deskripsi, File PDF.
   Sama polanya dengan PDF SOP di fitur Layanan.
   ========================================================================= */
function ppid_dokumen_register_cpt() {
    register_post_type('ppid_dokumen', array(
        'labels' => array(
            'name'          => 'Dokumen PPID',
            'singular_name' => 'Dokumen PPID',
            'add_new'       => 'Tambah Dokumen',
            'add_new_item'  => 'Tambah Dokumen Baru',
            'edit_item'     => 'Edit Dokumen',
            'all_items'     => 'Semua Dokumen',
            'not_found'     => 'Belum ada dokumen.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-media-document',
        'menu_position'       => 26,
        'supports'            => array('title', 'page-attributes'),
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'ppid_dokumen_register_cpt');

function ppid_dokumen_add_meta_box() {
    add_meta_box('ppid_dokumen_detail', 'Detail Dokumen', 'ppid_dokumen_meta_box_html', 'ppid_dokumen', 'normal', 'high');
}
add_action('add_meta_boxes', 'ppid_dokumen_add_meta_box');

function ppid_dokumen_meta_box_html($post) {
    wp_nonce_field('ppid_dokumen_save_meta', 'ppid_dokumen_meta_nonce');
    $deskripsi = get_post_meta($post->ID, '_ppid_dok_deskripsi', true);
    $pdf_id    = get_post_meta($post->ID, '_ppid_dok_pdf_id', true);
    ?>
    <p>
        <label><strong>Deskripsi Singkat</strong></label><br>
        <input type="text" name="ppiddok_deskripsi" value="<?php echo esc_attr($deskripsi); ?>" style="width:100%;max-width:600px;" placeholder="Contoh: Dokumen resmi pembentukan PPID Pembantu">
    </p>
    <p>
        <label><strong>File PDF</strong></label><br>
        <span id="ppiddok-pdf-preview" style="display:block;margin-bottom:8px;">
            <?php if ($pdf_id && get_attached_file($pdf_id)): ?>
                <span class="dashicons dashicons-media-document"></span>
                <a href="<?php echo esc_url(wp_get_attachment_url($pdf_id)); ?>" target="_blank"><?php echo esc_html(basename(get_attached_file($pdf_id))); ?></a>
            <?php else: ?>
                <em style="color:#888;">Belum ada file dipilih.</em>
            <?php endif; ?>
        </span>
        <input type="hidden" name="ppiddok_pdf_id" id="ppiddok_pdf_id" value="<?php echo esc_attr($pdf_id); ?>">
        <button type="button" class="button" id="ppiddok-pilih-pdf">Pilih / Ganti File PDF</button>
    </p>
    <p style="color:#777;">Nama dokumen diisi di kotak Judul paling atas.</p>
    <?php
}

function ppid_dokumen_save_meta($post_id) {
    if (!isset($_POST['ppid_dokumen_meta_nonce']) || !wp_verify_nonce($_POST['ppid_dokumen_meta_nonce'], 'ppid_dokumen_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['ppiddok_deskripsi'])) update_post_meta($post_id, '_ppid_dok_deskripsi', sanitize_text_field($_POST['ppiddok_deskripsi']));
    if (isset($_POST['ppiddok_pdf_id'])) {
        $pid = intval($_POST['ppiddok_pdf_id']);
        if ($pid > 0) update_post_meta($post_id, '_ppid_dok_pdf_id', $pid);
        else delete_post_meta($post_id, '_ppid_dok_pdf_id');
    }
}
add_action('save_post_ppid_dokumen', 'ppid_dokumen_save_meta');

/* =========================================================================
   49. CSS PPID (tema hijau, tab interface)
   ========================================================================= */
function ppid_css() {
    wp_enqueue_style('dashicons');
    ?>
    <style>
      .ppid-hero { background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:16px; padding:36px 40px; color:#fff; margin-bottom:30px; }
      .ppid-breadcrumb { font-size:13px; opacity:0.85; margin-bottom:14px; }
      .ppid-breadcrumb strong { font-weight:700; }
      .ppid-hero h2 { font-size:34px; font-weight:800; margin:0 0 12px; }
      .ppid-hero p { font-size:15px; line-height:1.6; opacity:0.95; max-width:700px; margin:0; }

      .ppid-wrap { max-width:1100px; width:100% !important; margin:0 auto !important; box-sizing:border-box; padding:0 20px; font-family:Arial,Helvetica,sans-serif; float:none !important; }

      .ppid-section-title { display:flex; align-items:center; gap:10px; font-size:20px; font-weight:800; color:#123c24; margin:0 0 20px; padding-top:10px; }
      .ppid-section-title .dashicons { color:#1f7a4d; }

      .ppid-profil-grid { display:grid; grid-template-columns:1.5fr 1fr; gap:20px; align-items:start; margin-bottom:44px; }
      .ppid-tentang-box { background:#eaf3ee; border-radius:14px; padding:26px; }
      .ppid-tentang-box h4 { display:flex; align-items:center; gap:10px; color:#123c24; font-size:15px; letter-spacing:0.5px; text-transform:uppercase; margin:0 0 14px; }
      .ppid-tentang-box p { font-size:14px; line-height:1.8; color:#1f2937; margin:0; }
      .ppid-info-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:18px 20px; display:flex; gap:14px; align-items:flex-start; margin-bottom:16px; }
      .ppid-info-icon { width:38px; height:38px; border-radius:10px; background:#eaf3ee; color:#1f7a4d; display:flex; align-items:center; justify-content:center; flex:0 0 38px; }
      .ppid-info-label { font-size:11px; color:#9ca3af; font-weight:700; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px; }
      .ppid-info-value { font-size:14px; font-weight:700; color:#111827; line-height:1.4; }

      .ppid-tugas-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:18px; margin-bottom:44px; }
      .ppid-tugas-card { display:flex; gap:16px; border:1px solid #e5e7eb; border-radius:12px; padding:20px; }
      .ppid-tugas-num { flex:0 0 30px; width:30px; height:30px; border-radius:50%; background:#eaf3ee; color:#1f7a4d; font-weight:700; font-size:13px; display:flex; align-items:center; justify-content:center; }
      .ppid-tugas-text { font-size:14px; line-height:1.7; color:#1f2937; }

      .ppid-bagan-wrap { text-align:center; margin-bottom:44px; }
      .ppid-bagan-wrap img { max-width:100%; border-radius:12px; border:1px solid #e5e7eb; }

      .ppid-dok-card { display:flex; align-items:center; justify-content:space-between; gap:16px; background:#eaf3ee; border-radius:14px; padding:20px 24px; margin-bottom:14px; flex-wrap:wrap; }
      .ppid-dok-left { display:flex; align-items:center; gap:16px; }
      .ppid-dok-icon { width:46px; height:46px; border-radius:10px; background:#1f7a4d; color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px; flex:0 0 46px; }
      .ppid-dok-nama { font-weight:700; font-size:15px; color:#111827; }
      .ppid-dok-desc { font-size:13px; color:#6b7280; }
      .ppid-dok-btn { background:#1f7a4d; color:#fff; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:700; font-size:13px; white-space:nowrap; }
      .ppid-dok-btn:hover { background:#186339; }

      @media (max-width:800px) {
        .ppid-profil-grid { grid-template-columns:1fr; }
        .ppid-tugas-grid { grid-template-columns:1fr; }
        .ppid-hero h2 { font-size:24px; }
      }
    </style>
    <?php
}

/* =========================================================================
   50. SHORTCODE [ppid_pembantu]
   Satu shortcode lengkap: Hero + Tab (Profil PPID, Tugas PPID,
   Struktur Organisasi, Surat Keputusan/Dokumen).

   Cara pakai:
   [ppid_pembantu]
   ========================================================================= */
function ppid_pembantu_shortcode_render() {
    ob_start();
    ppid_css();

    $uid = 'ppid-' . mt_rand(1000, 9999);
    $tugas_list = array_filter(array_map('trim', explode("\n", ppid_get('tugas'))));
    $bagan_id = ppid_get('bagan_id');
    $bagan_url = ($bagan_id && get_attached_file($bagan_id)) ? wp_get_attachment_url($bagan_id) : '';

    $dok_query = new WP_Query(array(
        'post_type'      => 'ppid_dokumen',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    ));
    ?>
    <div class="ppid-wrap">
        <div class="ppid-hero">
            <div class="ppid-breadcrumb">Beranda / <strong>PPID</strong></div>
            <h2><?php echo esc_html(ppid_get('hero_judul', 'PPID Pembantu')); ?></h2>
            <?php if (ppid_get('hero_desc')): ?><p><?php echo esc_html(ppid_get('hero_desc')); ?></p><?php endif; ?>
        </div>

        <?php if (ppid_get('tentang') || ppid_get('dasar_hukum') || ppid_get('status')): ?>
        <div class="ppid-section-title"><span class="dashicons dashicons-id"></span> Profil PPID</div>
        <div class="ppid-profil-grid">
            <?php if (ppid_get('tentang')): ?>
            <div class="ppid-tentang-box">
                <h4><span class="dashicons dashicons-building"></span> Tentang PPID</h4>
                <p><?php echo nl2br(esc_html(ppid_get('tentang'))); ?></p>
            </div>
            <?php endif; ?>
            <div>
                <?php if (ppid_get('dasar_hukum')): ?>
                <div class="ppid-info-card">
                    <div class="ppid-info-icon"><span class="dashicons dashicons-shield"></span></div>
                    <div><div class="ppid-info-label">Dasar Hukum</div><div class="ppid-info-value"><?php echo esc_html(ppid_get('dasar_hukum')); ?></div></div>
                </div>
                <?php endif; ?>
                <?php if (ppid_get('status')): ?>
                <div class="ppid-info-card">
                    <div class="ppid-info-icon"><span class="dashicons dashicons-yes-alt"></span></div>
                    <div><div class="ppid-info-label">Status</div><div class="ppid-info-value"><?php echo esc_html(ppid_get('status')); ?></div></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($tugas_list)): ?>
        <div class="ppid-section-title"><span class="dashicons dashicons-clipboard"></span> Tugas PPID</div>
        <div class="ppid-tugas-grid">
            <?php foreach ($tugas_list as $i => $t): ?>
                <div class="ppid-tugas-card">
                    <div class="ppid-tugas-num"><?php echo $i + 1; ?></div>
                    <div class="ppid-tugas-text"><?php echo esc_html($t); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($bagan_url): ?>
        <div class="ppid-section-title"><span class="dashicons dashicons-networking"></span> Struktur Organisasi</div>
        <div class="ppid-bagan-wrap"><img src="<?php echo esc_url($bagan_url); ?>" alt="Struktur Organisasi PPID Pembantu"></div>
        <?php endif; ?>

        <?php if ($dok_query->have_posts()): ?>
        <div class="ppid-section-title"><span class="dashicons dashicons-media-document"></span> Surat Keputusan / Dokumen PPID</div>
        <?php while ($dok_query->have_posts()): $dok_query->the_post();
            $desc = get_post_meta(get_the_ID(), '_ppid_dok_deskripsi', true);
            $pdf_id = get_post_meta(get_the_ID(), '_ppid_dok_pdf_id', true);
            $pdf_url = ($pdf_id && get_attached_file($pdf_id)) ? wp_get_attachment_url($pdf_id) : '';
            ?>
            <div class="ppid-dok-card">
                <div class="ppid-dok-left">
                    <div class="ppid-dok-icon"><span class="dashicons dashicons-media-document"></span></div>
                    <div>
                        <div class="ppid-dok-nama"><?php echo esc_html(get_the_title()); ?></div>
                        <?php if ($desc): ?><div class="ppid-dok-desc"><?php echo esc_html($desc); ?></div><?php endif; ?>
                    </div>
                </div>
                <?php if ($pdf_url): ?>
                    <a class="ppid-dok-btn" href="<?php echo esc_url($pdf_url); ?>" target="_blank">&#128196; Buka Dokumen</a>
                <?php endif; ?>
            </div>
        <?php endwhile; wp_reset_postdata(); endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('ppid_pembantu', 'ppid_pembantu_shortcode_render');

/* =========================================================================
   51. CUSTOM POST TYPE "Welcome Slide"
   Slider foto sederhana buat section "Selamat Datang" di Home -
   cuma foto (+ caption opsional), TANPA judul besar/tombol seperti
   Hero Banner (itu fitur terpisah). Admin CRUD: Featured Image,
   Caption opsional, Urutan.
   ========================================================================= */
function welcome_slide_register_cpt() {
    register_post_type('welcome_slide', array(
        'labels' => array(
            'name'          => 'Welcome Slider',
            'singular_name' => 'Slide',
            'add_new'       => 'Tambah Foto',
            'add_new_item'  => 'Tambah Foto Slider',
            'edit_item'     => 'Edit Foto Slider',
            'all_items'     => 'Semua Foto',
            'not_found'     => 'Belum ada foto.',
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-format-gallery',
        'menu_position'       => 18,
        'supports'            => array('title', 'thumbnail', 'page-attributes'),
        'show_in_rest'        => false,
        'has_archive'         => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'capability_type'     => 'post',
    ));
}
add_action('init', 'welcome_slide_register_cpt');

function welcome_slide_theme_support() {
    add_theme_support('post-thumbnails', array('welcome_slide'));
}
add_action('after_setup_theme', 'welcome_slide_theme_support');

/* Meta box: Subjudul + Tombol (opsional) per slide */
function welcome_slide_add_meta_box() {
    add_meta_box('welcome_slide_detail', 'Teks Slide (opsional)', 'welcome_slide_meta_box_html', 'welcome_slide', 'normal', 'high');
}
add_action('add_meta_boxes', 'welcome_slide_add_meta_box');

function welcome_slide_meta_box_html($post) {
    wp_nonce_field('welcome_slide_save_meta', 'welcome_slide_meta_nonce');
    $subtitle  = get_post_meta($post->ID, '_ws_subtitle', true);
    $btn_text  = get_post_meta($post->ID, '_ws_button_text', true);
    $btn_url   = get_post_meta($post->ID, '_ws_button_url', true);
    ?>
    <p>
        <label><strong>Subjudul</strong></label><br>
        <textarea name="ws_subtitle" rows="2" style="width:100%;max-width:600px;" placeholder="Teks pendek di bawah judul, contoh: Grobogan Maju, Sejahtera dan Berkelanjutan!"><?php echo esc_textarea($subtitle); ?></textarea>
    </p>
    <p>
        <label><strong>Tombol - Teks</strong> (opsional)</label><br>
        <input type="text" name="ws_button_text" value="<?php echo esc_attr($btn_text); ?>" style="width:100%;max-width:300px;">
    </p>
    <p>
        <label><strong>Tombol - Link</strong> (opsional)</label><br>
        <input type="text" name="ws_button_url" value="<?php echo esc_attr($btn_url); ?>" style="width:100%;max-width:500px;">
    </p>
    <p style="color:#777;">
        Judul utama diisi di kotak <strong>Judul</strong> paling atas. Foto background diatur lewat kotak
        <strong>Featured Image</strong> di sisi kanan. Kosongkan Subjudul/Tombol kalau tidak perlu.
    </p>
    <?php
}

function welcome_slide_save_meta($post_id) {
    if (!isset($_POST['welcome_slide_meta_nonce']) || !wp_verify_nonce($_POST['welcome_slide_meta_nonce'], 'welcome_slide_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    if (isset($_POST['ws_subtitle'])) update_post_meta($post_id, '_ws_subtitle', sanitize_textarea_field($_POST['ws_subtitle']));
    if (isset($_POST['ws_button_text'])) update_post_meta($post_id, '_ws_button_text', sanitize_text_field($_POST['ws_button_text']));
    if (isset($_POST['ws_button_url'])) update_post_meta($post_id, '_ws_button_url', sanitize_text_field($_POST['ws_button_url']));
}
add_action('save_post_welcome_slide', 'welcome_slide_save_meta');

/* =========================================================================
   52. SHORTCODE [welcome_slider]
   Cara pakai: [welcome_slider height="420"]
   ========================================================================= */
function welcome_slider_shortcode_render($atts) {
    $atts = shortcode_atts(array('height' => '480'), $atts, 'welcome_slider');

    wp_enqueue_style('dashicons');

    $query = new WP_Query(array(
        'post_type'      => 'welcome_slide',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ));

    $slides = array();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $img = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : '';
            if (!$img) continue;
            $slides[] = array(
                'img'      => $img,
                'title'    => get_the_title(),
                'subtitle' => get_post_meta(get_the_ID(), '_ws_subtitle', true),
                'btn_text' => get_post_meta(get_the_ID(), '_ws_button_text', true),
                'btn_url'  => get_post_meta(get_the_ID(), '_ws_button_url', true),
            );
        }
        wp_reset_postdata();
    }

    if (empty($slides)) {
        if (current_user_can('edit_posts')) {
            return '<p style="text-align:center;color:#888;padding:20px;border:1px dashed #ccc;">Belum ada foto Welcome Slider. Tambahkan lewat menu <strong>Welcome Slider &rarr; Tambah Foto</strong> di wp-admin, isi Judul + Foto (Subjudul/Tombol opsional).</p>';
        }
        return '';
    }

    ob_start();
    $uid = 'ws-' . mt_rand(1000, 9999);
    ?>
    <style>
      .ws-outer {
        position: relative; left: 50%; right: 50%;
        margin-left: -50vw; margin-right: -50vw;
        width: 100vw; max-width: 100vw; overflow: hidden;
      }
      .ws-slider { position: relative; width: 100%; height: <?php echo (int) $atts['height']; ?>px; }
      .ws-slide {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover; background-position: center;
        opacity: 0; transition: opacity 1.1s ease-in-out;
        display: flex; align-items: center;
      }
      .ws-slide.active { opacity: 1; z-index: 1; }
      .ws-slide::before {
        content: ""; position: absolute; top:0; left:0; width:100%; height:100%;
        background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 55%, rgba(0,0,0,0.1) 100%);
      }
      .ws-slide-content {
        position: relative; z-index: 2; max-width: 1100px; margin: 0 auto;
        padding: 0 40px; color: #fff; font-family: Arial, Helvetica, sans-serif;
      }
      .ws-slide-content h2 { font-family:Georgia,'Times New Roman',serif; font-size: 42px; font-weight: 700; margin: 0 0 14px; line-height: 1.2; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
      .ws-slide-content p { font-size: 16px; margin: 0 0 24px; max-width: 550px; opacity: 0.95; }
      .ws-btn { display: inline-block; padding: 12px 26px; border-radius: 4px; font-weight: 700; text-decoration: none; font-size: 14px; background: #1f7a4d; color: #fff; }
      .ws-btn:hover { opacity: 0.85; }

      .ws-nav-arrow {
        position: absolute; top: 50%; transform: translateY(-50%); z-index: 3;
        background: rgba(0,0,0,0.35); border: none; color: #fff;
        width: 52px; height: 52px; border-radius: 50%; font-size: 13px; font-weight: 700;
        text-transform: lowercase; cursor: pointer; display: flex; align-items: center; justify-content: center;
        font-family: Arial, sans-serif;
      }
      .ws-nav-arrow:hover { background: rgba(0,0,0,0.55); }
      .ws-nav-prev { left: 20px; }
      .ws-nav-next { right: 20px; }

      .ws-dots { position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); z-index: 3; display: flex; gap: 10px; }
      .ws-dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; border: none; padding: 0; }
      .ws-dot.active { background: #fff; }

      @media (max-width: 700px) {
        .ws-slider { height: 60vh; min-height: 340px; }
        .ws-slide-content h2 { font-size: 26px; }
        .ws-slide-content p { font-size: 14px; }
        .ws-nav-arrow { width: 40px; height: 40px; font-size: 11px; }
      }
    </style>
    <div class="ws-outer">
        <div class="ws-slider" id="<?php echo esc_attr($uid); ?>">
            <?php foreach ($slides as $i => $s): ?>
                <div class="ws-slide <?php echo $i === 0 ? 'active' : ''; ?>" style="background-image:url('<?php echo esc_url($s['img']); ?>');">
                    <div class="ws-slide-content">
                        <h2><?php echo esc_html($s['title']); ?></h2>
                        <?php if ($s['subtitle']): ?><p><?php echo esc_html($s['subtitle']); ?></p><?php endif; ?>
                        <?php if ($s['btn_text'] && $s['btn_url']): ?><a href="<?php echo esc_url($s['btn_url']); ?>" class="ws-btn"><?php echo esc_html($s['btn_text']); ?></a><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($slides) > 1): ?>
                <button type="button" class="ws-nav-arrow ws-nav-prev" onclick="wsPrev_<?php echo esc_js($uid); ?>()">Prev</button>
                <button type="button" class="ws-nav-arrow ws-nav-next" onclick="wsNext_<?php echo esc_js($uid); ?>()">Next</button>
                <div class="ws-dots">
                    <?php foreach ($slides as $i => $s): ?><button type="button" class="ws-dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="wsGoTo_<?php echo esc_js($uid); ?>(<?php echo (int) $i; ?>)"></button><?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (count($slides) > 1): ?>
    <script>
    (function(){
        var wrap = document.getElementById('<?php echo esc_js($uid); ?>');
        if (!wrap) return;
        var slides = wrap.querySelectorAll('.ws-slide');
        var dots = wrap.querySelectorAll('.ws-dot');
        var current = 0, timer;
        function show(i){
            slides.forEach(function(s, idx){ s.classList.toggle('active', idx === i); });
            dots.forEach(function(d, idx){ d.classList.toggle('active', idx === i); });
            current = i;
        }
        function next(){ show((current + 1) % slides.length); }
        function prev(){ show((current - 1 + slides.length) % slides.length); }
        function resetTimer(){ clearInterval(timer); timer = setInterval(next, 4500); }
        window['wsNext_<?php echo esc_js($uid); ?>'] = function(){ next(); resetTimer(); };
        window['wsPrev_<?php echo esc_js($uid); ?>'] = function(){ prev(); resetTimer(); };
        window['wsGoTo_<?php echo esc_js($uid); ?>'] = function(i){ show(i); resetTimer(); };
        resetTimer();
    })();
    </script>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('welcome_slider', 'welcome_slider_shortcode_render');

/* =========================================================================
   53. PENGUNJUNG WEBSITE (Total + Sedang Online, ringan tanpa plugin
   analytics tambahan). Dilacak lewat 'wp' hook di front-end saja.
   ========================================================================= */
function pengunjung_track_visitor() {
    if (is_admin()) return;
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $hash = md5($ip . $ua);

    // "Sedang Online": tandai visitor ini aktif selama 5 menit ke depan
    set_transient('pengunjung_online_' . $hash, 1, 5 * MINUTE_IN_SECONDS);

    // "Total Pengunjung": hitung 1x per pengunjung per hari (biar tidak dobel tiap refresh halaman)
    $daily_key = 'pengunjung_counted_' . $hash . '_' . date('Ymd');
    if (!get_transient($daily_key)) {
        set_transient($daily_key, 1, DAY_IN_SECONDS);
        $total = (int) get_option('pengunjung_total', 0);
        update_option('pengunjung_total', $total + 1);
    }
}
add_action('wp', 'pengunjung_track_visitor');

function pengunjung_count_online() {
    global $wpdb;
    $like = $wpdb->esc_like('_transient_pengunjung_online_') . '%';
    $count = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE %s", $like));
    return (int) $count;
}

/* =========================================================================
   54. SHORTCODE [pengunjung_counter]
   Cara pakai: [pengunjung_counter]
   ========================================================================= */
function pengunjung_counter_shortcode_render() {
    $total  = number_format_i18n((int) get_option('pengunjung_total', 0));
    $online = pengunjung_count_online();
    ob_start();
    ?>
    <style>
      .pc-wrap { display:flex; gap:16px; flex-wrap:wrap; font-family:Arial,sans-serif; }
      .pc-card { flex:1; min-width:160px; background:#eaf3ee; border-radius:14px; padding:20px 22px; display:flex; align-items:center; gap:14px; }
      .pc-icon { width:44px; height:44px; border-radius:10px; background:#1f7a4d; color:#fff; display:flex; align-items:center; justify-content:center; font-size:18px; flex:0 0 44px; }
      .pc-value { font-size:24px; font-weight:800; color:#123c24; line-height:1.2; }
      .pc-label { font-size:12px; color:#4b7a4f; font-weight:700; letter-spacing:0.5px; text-transform:uppercase; }
      .pc-dot { display:inline-block; width:8px; height:8px; border-radius:50%; background:#22c55e; margin-right:6px; animation:pcPulse 1.5s infinite; }
      @keyframes pcPulse { 0%{opacity:1;} 50%{opacity:0.3;} 100%{opacity:1;} }
    </style>
    <div class="pc-wrap">
        <div class="pc-card">
            <div class="pc-icon"><span class="dashicons dashicons-groups"></span></div>
            <div><div class="pc-value"><?php echo esc_html($total); ?></div><div class="pc-label">Total Pengunjung</div></div>
        </div>
        <div class="pc-card">
            <div class="pc-icon"><span class="dashicons dashicons-visibility"></span></div>
            <div><div class="pc-value"><span class="pc-dot"></span><?php echo esc_html($online); ?></div><div class="pc-label">Sedang Online</div></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('pengunjung_counter', 'pengunjung_counter_shortcode_render');

/* =========================================================================
   55. CUACA DEMAK (pakai Open-Meteo, API gratis TANPA perlu API key)
   Data di-cache 30 menit biar tidak nge-hit API tiap kali halaman dibuka.
   ========================================================================= */
function cuaca_weather_code_info($code) {
    $map = array(
        0  => array('Cerah', 'dashicons-sun'),
        1  => array('Cerah Berawan', 'dashicons-cloud'),
        2  => array('Berawan Sebagian', 'dashicons-cloud'),
        3  => array('Berawan', 'dashicons-cloud'),
        45 => array('Berkabut', 'dashicons-cloud'),
        48 => array('Berkabut', 'dashicons-cloud'),
        51 => array('Gerimis Ringan', 'dashicons-cloud'),
        53 => array('Gerimis', 'dashicons-cloud'),
        55 => array('Gerimis Lebat', 'dashicons-cloud'),
        56 => array('Gerimis Beku Ringan', 'dashicons-cloud'),
        57 => array('Gerimis Beku Lebat', 'dashicons-cloud'),
        61 => array('Hujan Ringan', 'dashicons-cloud'),
        63 => array('Hujan', 'dashicons-cloud'),
        65 => array('Hujan Lebat', 'dashicons-cloud'),
        66 => array('Hujan Beku Ringan', 'dashicons-cloud'),
        67 => array('Hujan Beku Lebat', 'dashicons-cloud'),
        71 => array('Salju Ringan', 'dashicons-cloud'),
        73 => array('Salju', 'dashicons-cloud'),
        75 => array('Salju Lebat', 'dashicons-cloud'),
        77 => array('Butiran Salju', 'dashicons-cloud'),
        80 => array('Hujan Lokal', 'dashicons-cloud'),
        81 => array('Hujan Lokal Lebat', 'dashicons-cloud'),
        82 => array('Hujan Sangat Lebat', 'dashicons-cloud'),
        85 => array('Hujan Salju Ringan', 'dashicons-cloud'),
        86 => array('Hujan Salju Lebat', 'dashicons-cloud'),
        95 => array('Badai Petir', 'dashicons-cloud'),
        96 => array('Badai Petir dengan Hujan Es', 'dashicons-cloud'),
        99 => array('Badai Petir dengan Hujan Es Lebat', 'dashicons-cloud'),
    );
    return isset($map[$code]) ? $map[$code] : array('Tidak diketahui', 'dashicons-cloud');
}

function cuaca_get_demak_data() {
    $cached = get_transient('cuaca_demak_cache');
    if ($cached !== false) return $cached;
    $stale = get_transient('cuaca_demak_stale_cache');

    // Koordinat Kecamatan Kebonagung, Demak
    $url = 'https://api.open-meteo.com/v1/forecast?latitude=-6.8944&longitude=110.6382&current=temperature_2m,wind_speed_10m,weather_code&timezone=Asia%2FJakarta';
    $response = wp_remote_get($url, array(
        'timeout'     => 12,
        'redirection' => 3,
        'headers'     => array('Accept' => 'application/json'),
    ));

    if (is_wp_error($response)) return is_array($stale) ? $stale : $response;
    if (wp_remote_retrieve_response_code($response) !== 200) {
        return is_array($stale) ? $stale : new WP_Error('cuaca_http_error', 'Layanan cuaca mengembalikan respons yang tidak berhasil.');
    }
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        return is_array($stale) ? $stale : new WP_Error('cuaca_invalid_response', 'Respons layanan cuaca tidak dapat dibaca.');
    }

    $current = isset($data['current']) ? $data['current'] : (isset($data['current_weather']) ? $data['current_weather'] : null);
    if (!is_array($current)) {
        return is_array($stale) ? $stale : new WP_Error('cuaca_missing_data', 'Data cuaca terkini tidak tersedia.');
    }

    $temperature = isset($current['temperature_2m']) ? $current['temperature_2m'] : (isset($current['temperature']) ? $current['temperature'] : null);
    $wind_speed = isset($current['wind_speed_10m']) ? $current['wind_speed_10m'] : (isset($current['windspeed']) ? $current['windspeed'] : null);
    $weather_code = isset($current['weather_code']) ? $current['weather_code'] : (isset($current['weathercode']) ? $current['weathercode'] : null);
    if (!is_numeric($temperature) || !is_numeric($wind_speed) || !is_numeric($weather_code)) {
        return is_array($stale) ? $stale : new WP_Error('cuaca_incomplete_data', 'Data cuaca yang diterima belum lengkap.');
    }

    $result = array(
        'suhu'  => round((float) $temperature),
        'angin' => round((float) $wind_speed),
        'kode'  => (int) $weather_code,
    );
    set_transient('cuaca_demak_cache', $result, 30 * MINUTE_IN_SECONDS);
    set_transient('cuaca_demak_stale_cache', $result, DAY_IN_SECONDS);
    return $result;
}

/* =========================================================================
   56. SHORTCODE [cuaca_demak]
   Cara pakai: [cuaca_demak]
   ========================================================================= */
function cuaca_demak_shortcode_render() {
    wp_enqueue_style('dashicons');
    $data = cuaca_get_demak_data();
    $weather_id = 'cd-weather-' . wp_rand(10000, 99999);
    ob_start();
    ?>
    <style>
      .cd-card { width:100%; min-height:150px; box-sizing:border-box; background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:16px; padding:24px 28px; color:#fff; display:flex; align-items:center; gap:20px; font-family:Arial,sans-serif; overflow-wrap:anywhere; }
      .cd-icon { font-size:44px; opacity:0.9; }
      .cd-suhu { font-size:32px; font-weight:800; }
      .cd-desc { font-size:14px; opacity:0.9; }
      .cd-lokasi { font-size:12px; opacity:0.75; margin-top:4px; }
      .cd-angin { font-size:12px; opacity:0.85; margin-top:6px; }
      @media (max-width:600px) { .cd-card { min-height:130px; padding:20px; gap:14px; } .cd-icon { font-size:36px; } }
    </style>
    <?php if (is_array($data) && isset($data['kode'], $data['suhu'], $data['angin'])): $info = cuaca_weather_code_info($data['kode']); ?>
        <div class="cd-card">
            <div class="cd-icon dashicons <?php echo esc_attr($info[1]); ?>"></div>
            <div>
                <div class="cd-suhu"><?php echo esc_html($data['suhu']); ?>&deg;C</div>
                <div class="cd-desc"><?php echo esc_html($info[0]); ?></div>
                <div class="cd-angin">Angin: <?php echo esc_html($data['angin']); ?> km/jam</div>
                <div class="cd-lokasi">Kecamatan Kebonagung, Demak</div>
            </div>
        </div>
    <?php else: ?>
        <div class="cd-card" id="<?php echo esc_attr($weather_id); ?>" aria-live="polite">
            <div class="cd-icon dashicons dashicons-cloud" aria-hidden="true"></div>
            <div class="cd-weather-details">
                <div class="cd-suhu">Cuaca Demak</div>
                <div class="cd-desc">Memuat data cuaca...</div>
                <div class="cd-lokasi">Kecamatan Kebonagung, Demak</div>
            </div>
        </div>
        <script>
        (function(){
            var card = document.getElementById('<?php echo esc_js($weather_id); ?>');
            if (!card || !window.fetch) return;
            var url = 'https://api.open-meteo.com/v1/forecast?latitude=-6.8944&longitude=110.6382&current=temperature_2m,wind_speed_10m,weather_code&timezone=Asia%2FJakarta';
            fetch(url).then(function(response){
                if (!response.ok) throw new Error('Weather request failed');
                return response.json();
            }).then(function(data){
                var current = data.current;
                if (!current || typeof current.temperature_2m !== 'number' || typeof current.wind_speed_10m !== 'number') {
                    throw new Error('Weather data unavailable');
                }
                var descriptions = {
                    0:'Cerah', 1:'Cerah berawan', 2:'Berawan sebagian', 3:'Berawan',
                    45:'Berkabut', 48:'Berkabut', 51:'Gerimis ringan', 53:'Gerimis',
                    55:'Gerimis lebat', 61:'Hujan ringan', 63:'Hujan', 65:'Hujan lebat',
                    80:'Hujan lokal', 81:'Hujan lokal lebat', 82:'Hujan sangat lebat',
                    95:'Badai petir', 96:'Badai petir', 99:'Badai petir'
                };
                var content = card.querySelector('.cd-weather-details');
                if (!content) return;
                content.innerHTML = '';
                var temperature = document.createElement('div');
                temperature.className = 'cd-suhu';
                temperature.textContent = Math.round(current.temperature_2m) + '\u00b0C';
                var description = document.createElement('div');
                description.className = 'cd-desc';
                description.textContent = descriptions[current.weather_code] || 'Kondisi cuaca terkini';
                var wind = document.createElement('div');
                wind.className = 'cd-angin';
                wind.textContent = 'Angin: ' + Math.round(current.wind_speed_10m) + ' km/jam';
                var location = document.createElement('div');
                location.className = 'cd-lokasi';
                location.textContent = 'Kecamatan Kebonagung, Demak';
                content.appendChild(temperature);
                content.appendChild(description);
                content.appendChild(wind);
                content.appendChild(location);
            }).catch(function(){
                var message = card.querySelector('.cd-desc');
                if (message) message.textContent = 'Data cuaca sementara tidak tersedia. Silakan coba lagi nanti.';
            });
        })();
        </script>
    <?php endif;
    return ob_get_clean();
}
add_shortcode('cuaca_demak', 'cuaca_demak_shortcode_render');

/* =========================================================================
   57. PETA LOKASI (Settings > Widget Beranda) + SHORTCODE [peta_demak]
   Admin tinggal paste kode embed dari Google Maps (Share > Embed a map).
   ========================================================================= */
function widget_beranda_add_settings_page() {
    add_options_page('Widget Beranda', 'Widget Beranda', 'manage_options', 'widget-beranda', 'widget_beranda_settings_page_html');
}
add_action('admin_menu', 'widget_beranda_add_settings_page');

function widget_beranda_get($key, $default = '') {
    $opt = get_option('widget_beranda_settings', array());
    return isset($opt[$key]) ? $opt[$key] : $default;
}

function widget_beranda_settings_page_html() {
    if (!current_user_can('manage_options')) return;
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    ?>
    <div class="wrap">
        <h1>Widget Beranda</h1>
        <?php if ($updated): ?><div class="notice notice-success"><p>Pengaturan tersimpan.</p></div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="widget_beranda_save">
            <?php wp_nonce_field('widget_beranda_save_nonce', 'widget_beranda_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label>Link Peta Google Maps</label></th>
                    <td>
                        <input type="url" name="maps_url" class="large-text code" value="<?php echo esc_attr(widget_beranda_get('maps_url')); ?>" placeholder="https://www.google.com/maps/embed?pb=...">
                        <p class="description">
                            <strong>PENTING:</strong> masukkan URL-nya SAJA, jangan paste kode <code>&lt;iframe&gt;</code> lengkap
                            (server situs ini akan menolak/blokir kalau ada tag <code>&lt;iframe&gt;</code> dikirim lewat form).<br><br>
                            Cara ambil URL-nya: buka <a href="https://maps.google.com" target="_blank">Google Maps</a> &rarr; cari lokasi Kecamatan Kebonagung &rarr;
                            klik <strong>Bagikan</strong> &rarr; tab <strong>Sematkan peta</strong> &rarr; klik <strong>SALIN HTML</strong> &rarr;
                            dari kode yang muncul (mirip <code>&lt;iframe src="https://www.google.com/maps/embed?pb=..." ...&gt;&lt;/iframe&gt;</code>),
                            copy <strong>HANYA bagian di antara tanda kutip setelah <code>src=</code></strong> (yang diawali <code>https://www.google.com/maps/embed?pb=</code>),
                            lalu paste ke kotak di atas.
                        </p>
                    </td>
                </tr>
            </table>
            <?php submit_button('Simpan Widget Beranda'); ?>
        </form>
    </div>
    <?php
}

function widget_beranda_save_handler() {
    if (!isset($_POST['widget_beranda_nonce']) || !wp_verify_nonce($_POST['widget_beranda_nonce'], 'widget_beranda_save_nonce')) wp_die('Nonce tidak valid.');
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');

    $data = array('maps_url' => esc_url_raw($_POST['maps_url'] ?? ''));
    update_option('widget_beranda_settings', $data);
    wp_redirect(admin_url('options-general.php?page=widget-beranda&updated=1'));
    exit;
}
add_action('admin_post_widget_beranda_save', 'widget_beranda_save_handler');

function peta_demak_shortcode_render() {
    $maps_url = widget_beranda_get('maps_url');
    ob_start();
    ?>
    <style>
      .pd-wrap { border-radius:16px; overflow:hidden; border:1px solid #e5e7eb; }
      .pd-wrap iframe { width:100%; min-height:320px; border:0; display:block; }
      .pd-empty { padding:30px; text-align:center; color:#888; font-family:Arial,sans-serif; }
    </style>
    <div class="pd-wrap">
        <?php if ($maps_url): ?>
            <iframe src="<?php echo esc_url($maps_url); ?>" width="100%" height="360" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <?php else: ?>
            <div class="pd-empty">
                <?php if (current_user_can('manage_options')): ?>
                    Peta belum diatur. Isi lewat <strong>Settings &rarr; Widget Beranda</strong>.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('peta_demak', 'peta_demak_shortcode_render');

/* =========================================================================
   58. SHORTCODE [jam_digital]
   Jam digital live update pakai JavaScript murni (WIB).
   Cara pakai: [jam_digital]
   ========================================================================= */
function jam_digital_shortcode_render() {
    $uid = 'jd-' . mt_rand(1000, 9999);
    ob_start();
    ?>
    <style>
      .jd-card { background:linear-gradient(135deg,#123c24,#1f7a4d); border-radius:16px; padding:24px 28px; color:#fff; text-align:center; font-family:Arial,sans-serif; }
      .jd-jam { font-size:38px; font-weight:800; letter-spacing:2px; font-variant-numeric:tabular-nums; }
      .jd-tanggal { font-size:13px; opacity:0.9; margin-top:6px; }
    </style>
    <div class="jd-card">
        <div class="jd-jam" id="<?php echo esc_attr($uid); ?>-jam">--:--:--</div>
        <div class="jd-tanggal" id="<?php echo esc_attr($uid); ?>-tgl"></div>
    </div>
    <script>
    (function(){
        var elJam = document.getElementById('<?php echo esc_js($uid); ?>-jam');
        var elTgl = document.getElementById('<?php echo esc_js($uid); ?>-tgl');
        var hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        var bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        function pad(n){ return n < 10 ? '0'+n : n; }
        function tick(){
            var now = new Date();
            var utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            var wib = new Date(utc + (7 * 3600000));
            if (elJam) elJam.textContent = pad(wib.getHours())+':'+pad(wib.getMinutes())+':'+pad(wib.getSeconds())+' WIB';
            if (elTgl) elTgl.textContent = hari[wib.getDay()]+', '+wib.getDate()+' '+bulan[wib.getMonth()]+' '+wib.getFullYear();
        }
        tick();
        setInterval(tick, 1000);
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('jam_digital', 'jam_digital_shortcode_render');

/* =========================================================================
   59. SHORTCODE [widget_beranda]
   Gabungan Cuaca + Jam Digital + Peta + Pengunjung dalam 1 grid rapi,
   biar tidak perlu nyusun manual 4 shortcode terpisah yang numpuk
   lebar penuh satu-satu. Tinggal pasang shortcode ini SAJA di Home.

   Cara pakai: [widget_beranda]
   ========================================================================= */
function widget_beranda_combined_shortcode_render() {
    ob_start();
    ?>
    <style>
      .wb-wrap { max-width:1100px; width:100% !important; margin:30px auto !important; box-sizing:border-box; padding:0 20px; float:none !important; }
      .wb-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
      .wb-span2 { grid-column:1 / -1; }
      .wb-grid .cd-card, .wb-grid .jd-card { height:100%; box-sizing:border-box; margin:0; }
      .wb-grid .pd-wrap { margin:0; }
      .wb-grid .pc-wrap { margin:0; }
      @media (max-width:700px) {
        .wb-grid { grid-template-columns:1fr; }
      }
    </style>
    <div class="wb-wrap">
        <div class="wb-grid">
            <div class="wb-cell"><?php echo cuaca_demak_shortcode_render(); ?></div>
            <div class="wb-cell"><?php echo jam_digital_shortcode_render(); ?></div>
            <div class="wb-cell wb-span2"><?php echo peta_demak_shortcode_render(); ?></div>
            <div class="wb-cell wb-span2"><?php echo pengunjung_counter_shortcode_render(); ?></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('widget_beranda', 'widget_beranda_combined_shortcode_render');

/* =========================================================================
   60. WIDGET AKSESIBILITAS (selalu muncul di semua halaman, otomatis
   lewat wp_footer - TIDAK perlu shortcode). Tombol mengambang di
   kiri bawah, buka panel: Perbesar/Perkecil Teks, Kontras Tinggi,
   Reset. Preferensi disimpan di localStorage browser pengunjung.
   ========================================================================= */
function aksesibilitas_render_widget() {
    if (is_admin()) return;
    ?>
    <style>
      #acc-widget-btn {
        position: fixed; left: 20px; bottom: 20px; z-index: 99998;
        width: 52px; height: 52px; border-radius: 50%;
        background: #1f7a4d; color: #fff; border: none;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; cursor: pointer; box-shadow: 0 3px 12px rgba(0,0,0,0.25);
      }
      #acc-widget-btn:hover { background: #186339; }
      #acc-widget-panel {
        position: fixed; left: 20px; bottom: 82px; z-index: 99998;
        width: 260px; background: #fff; border-radius: 14px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.18); padding: 18px;
        font-family: Arial, Helvetica, sans-serif; display: none;
      }
      #acc-widget-panel.open { display: block; }
      #acc-widget-panel h4 { margin: 0 0 14px; font-size: 14px; color: #123c24; }
      .acc-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
      .acc-row span { font-size: 13px; color: #374151; }
      .acc-btn-group { display: flex; gap: 6px; }
      .acc-btn-group button, .acc-toggle-btn, .acc-reset-btn {
        border: 1px solid #d1d5db; background: #f9fafb; color: #123c24;
        border-radius: 6px; padding: 6px 10px; font-size: 13px; cursor: pointer; font-weight: 700;
      }
      .acc-btn-group button:hover, .acc-toggle-btn:hover, .acc-reset-btn:hover { background: #eaf3ee; }
      .acc-toggle-btn.active { background: #1f7a4d; color: #fff; border-color: #1f7a4d; }
      .acc-reset-btn { width: 100%; margin-top: 6px; text-align: center; }

      html.acc-fs-2 body, html.acc-fs-2 body * { font-size: 108% !important; }
      html.acc-fs-3 body, html.acc-fs-3 body * { font-size: 120% !important; }
      html.acc-contrast body { background: #000 !important; color: #fff !important; }
      html.acc-contrast body * { background-color: #000 !important; color: #ffeb3b !important; border-color: #ffeb3b !important; }
      html.acc-contrast a { color: #4fc3f7 !important; }
      html.acc-grayscale { filter: grayscale(100%); }
      html.acc-underline a { text-decoration: underline !important; }
      #acc-reading-badge {
        position: fixed; left: 20px; bottom: 82px; z-index: 99997;
        background: #123c24; color: #fff; padding: 10px 16px; border-radius: 30px;
        font-family: Arial, sans-serif; font-size: 13px; font-weight: 700;
        display: none; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(0,0,0,0.25);
      }
      #acc-reading-badge.active { display: flex; }
      #acc-reading-badge button { background: #dc2626; color: #fff; border: none; border-radius: 20px; padding: 4px 10px; font-size: 12px; cursor: pointer; font-weight: 700; }
    </style>
    <button type="button" id="acc-widget-btn" aria-label="Aksesibilitas" title="Fitur Aksesibilitas">
        <span class="dashicons dashicons-universal-access-alt"></span>
    </button>
    <div id="acc-reading-badge">&#128266; Sedang membacakan halaman&hellip; <button type="button" onclick="accStopReading()">Stop</button></div>
    <div id="acc-widget-panel">
        <h4>Fitur Aksesibilitas</h4>
        <div class="acc-row">
            <span>Ukuran Teks</span>
            <div class="acc-btn-group">
                <button type="button" onclick="accSetFontSize(1)">A</button>
                <button type="button" onclick="accSetFontSize(2)">A+</button>
                <button type="button" onclick="accSetFontSize(3)">A++</button>
            </div>
        </div>
        <div class="acc-row">
            <span>Kontras Tinggi</span>
            <button type="button" id="acc-contrast-btn" class="acc-toggle-btn" onclick="accToggleContrast()">Aktifkan</button>
        </div>
        <div class="acc-row">
            <span>Skala Abu-abu</span>
            <button type="button" id="acc-grayscale-btn" class="acc-toggle-btn" onclick="accToggleGrayscale()">Aktifkan</button>
        </div>
        <div class="acc-row">
            <span>Garis Bawah Link</span>
            <button type="button" id="acc-underline-btn" class="acc-toggle-btn" onclick="accToggleUnderline()">Aktifkan</button>
        </div>
        <div class="acc-row">
            <span>Bacakan Halaman</span>
            <button type="button" id="acc-speak-btn" class="acc-toggle-btn" onclick="accToggleSpeak()">&#128266; Mulai</button>
        </div>
        <div class="acc-row">
            <span>Suara saat Klik</span>
            <button type="button" id="acc-clickspeak-btn" class="acc-toggle-btn" onclick="accToggleClickSpeak()">&#128276; Aktifkan</button>
        </div>
        <button type="button" class="acc-reset-btn" onclick="accReset()">Reset ke Default</button>
    </div>
    <script>
    (function(){
        var html = document.documentElement;
        var btn = document.getElementById('acc-widget-btn');
        var panel = document.getElementById('acc-widget-panel');
        var contrastBtn = document.getElementById('acc-contrast-btn');
        var grayscaleBtn = document.getElementById('acc-grayscale-btn');
        var underlineBtn = document.getElementById('acc-underline-btn');
        var speakBtn = document.getElementById('acc-speak-btn');
        var readingBadge = document.getElementById('acc-reading-badge');
        var synth = window.speechSynthesis;

        btn.addEventListener('click', function(){ panel.classList.toggle('open'); });

        function applyFontSize(level){
            html.classList.remove('acc-fs-1','acc-fs-2','acc-fs-3');
            html.classList.add('acc-fs-' + level);
        }
        window.accSetFontSize = function(level){
            localStorage.setItem('acc_fontsize', level);
            applyFontSize(level);
        };
        window.accToggleContrast = function(){
            var active = html.classList.toggle('acc-contrast');
            localStorage.setItem('acc_contrast', active ? '1' : '0');
            contrastBtn.classList.toggle('active', active);
            contrastBtn.textContent = active ? 'Nonaktifkan' : 'Aktifkan';
        };
        window.accToggleGrayscale = function(){
            var active = html.classList.toggle('acc-grayscale');
            localStorage.setItem('acc_grayscale', active ? '1' : '0');
            grayscaleBtn.classList.toggle('active', active);
            grayscaleBtn.textContent = active ? 'Nonaktifkan' : 'Aktifkan';
        };
        window.accToggleUnderline = function(){
            var active = html.classList.toggle('acc-underline');
            localStorage.setItem('acc_underline', active ? '1' : '0');
            underlineBtn.classList.toggle('active', active);
            underlineBtn.textContent = active ? 'Nonaktifkan' : 'Aktifkan';
        };

        // --- Text-to-Speech (Bacakan Halaman) pakai Web Speech API bawaan browser ---
        function getMainText(){
            var main = document.querySelector('main') || document.querySelector('#main') || document.querySelector('.site-main') || document.body;
            return main.innerText || main.textContent || '';
        }
        function pickIndonesianVoice(){
            var voices = synth.getVoices();
            for (var i = 0; i < voices.length; i++) {
                if (voices[i].lang && voices[i].lang.toLowerCase().indexOf('id') === 0) return voices[i];
            }
            return null;
        }
        window.accStopReading = function(){
            if (synth) synth.cancel();
            readingBadge.classList.remove('active');
            if (speakBtn) speakBtn.textContent = '\uD83D\uDD0A Mulai';
        };
        window.accToggleSpeak = function(){
            if (!synth) { alert('Maaf, browser Anda tidak mendukung fitur pembacaan suara.'); return; }
            if (synth.speaking) { accStopReading(); return; }
            var text = getMainText();
            if (!text.trim()) { alert('Tidak ada konten untuk dibacakan.'); return; }
            var utter = new SpeechSynthesisUtterance(text);
            var voice = pickIndonesianVoice();
            if (voice) utter.voice = voice;
            utter.lang = 'id-ID';
            utter.rate = 0.95;
            utter.onend = function(){ readingBadge.classList.remove('active'); speakBtn.textContent = '\uD83D\uDD0A Mulai'; };
            utter.onerror = function(){ readingBadge.classList.remove('active'); speakBtn.textContent = '\uD83D\uDD0A Mulai'; };
            synth.speak(utter);
            readingBadge.classList.add('active');
            speakBtn.textContent = 'Berhenti';
        };

        // --- Suara saat Klik (Voice on Click) ---
        var clickSpeakActive = false;
        var clickSpeakBtn = document.getElementById('acc-clickspeak-btn');
        var accClickSpeakHandler = null;

        function pickIndonesianVoiceForClick(){
            var voices = synth ? synth.getVoices() : [];
            for (var i = 0; i < voices.length; i++) {
                if (voices[i].lang && voices[i].lang.toLowerCase().indexOf('id') === 0) return voices[i];
            }
            return null;
        }

        function speakText(text) {
            if (!synth || !text || !text.trim()) return;
            // Jangan potong bacakan-halaman yang sedang berjalan
            synth.cancel();
            var utter = new SpeechSynthesisUtterance(text.trim());
            var voice = pickIndonesianVoiceForClick();
            if (voice) utter.voice = voice;
            utter.lang = 'id-ID';
            utter.rate = 1.0;
            utter.pitch = 1.0;
            synth.speak(utter);
        }

        function getClickText(el) {
            // Prioritas: aria-label > title > alt (img) > innerText bersih
            if (el.getAttribute('aria-label')) return el.getAttribute('aria-label');
            if (el.getAttribute('title'))      return el.getAttribute('title');
            if (el.tagName === 'IMG' && el.getAttribute('alt')) return el.getAttribute('alt');
            // Coba ambil dari elemen induk terdekat yang punya teks bermakna
            var text = el.innerText || el.textContent || '';
            // Bersihkan whitespace berlebih
            text = text.replace(/\s+/g, ' ').trim();
            // Batasi 200 karakter agar tidak terlalu panjang
            return text.length > 200 ? text.substring(0, 200) + '...' : text;
        }

        function enableClickSpeak() {
            clickSpeakActive = true;
            localStorage.setItem('acc_clickspeak', '1');
            clickSpeakBtn.classList.add('active');
            clickSpeakBtn.textContent = '\uD83D\uDD14 Nonaktifkan';
            // Elemen yang akan didengarkan kliknya
            var selector = 'a, button, [role="button"], input[type="submit"], input[type="button"], .pm-card, .acc-toggle-btn, [onclick], label';
            accClickSpeakHandler = function(e) {
                if (!clickSpeakActive) return;
                var target = e.target;
                // Naik ke induk terdekat yang cocok jika klik pada anak elemen (misal span di dalam a)
                var matched = target.closest ? target.closest(selector) : target;
                if (!matched) matched = target;
                var text = getClickText(matched);
                if (text) speakText(text);
            };
            document.addEventListener('click', accClickSpeakHandler, true);
        }

        function disableClickSpeak() {
            clickSpeakActive = false;
            localStorage.setItem('acc_clickspeak', '0');
            clickSpeakBtn.classList.remove('active');
            clickSpeakBtn.textContent = '\uD83D\uDD14 Aktifkan';
            if (accClickSpeakHandler) {
                document.removeEventListener('click', accClickSpeakHandler, true);
                accClickSpeakHandler = null;
            }
            if (synth) synth.cancel();
        }

        window.accToggleClickSpeak = function() {
            if (clickSpeakActive) { disableClickSpeak(); } else { enableClickSpeak(); }
        };

        window.accReset = function(){
            localStorage.removeItem('acc_fontsize');
            localStorage.removeItem('acc_contrast');
            localStorage.removeItem('acc_grayscale');
            localStorage.removeItem('acc_underline');
            localStorage.removeItem('acc_clickspeak');
            html.classList.remove('acc-fs-1','acc-fs-2','acc-fs-3','acc-contrast','acc-grayscale','acc-underline');
            contrastBtn.classList.remove('active'); contrastBtn.textContent = 'Aktifkan';
            grayscaleBtn.classList.remove('active'); grayscaleBtn.textContent = 'Aktifkan';
            underlineBtn.classList.remove('active'); underlineBtn.textContent = 'Aktifkan';
            disableClickSpeak();
            accStopReading();
        };

        // Terapkan preferensi click-speak tersimpan
        if (localStorage.getItem('acc_clickspeak') === '1') { enableClickSpeak(); }

        // Terapkan preferensi tersimpan
        var savedFs = localStorage.getItem('acc_fontsize');
        if (savedFs) applyFontSize(savedFs);
        if (localStorage.getItem('acc_contrast') === '1') {
            html.classList.add('acc-contrast'); contrastBtn.classList.add('active'); contrastBtn.textContent = 'Nonaktifkan';
        }
        if (localStorage.getItem('acc_grayscale') === '1') {
            html.classList.add('acc-grayscale'); grayscaleBtn.classList.add('active'); grayscaleBtn.textContent = 'Nonaktifkan';
        }
        if (localStorage.getItem('acc_underline') === '1') {
            html.classList.add('acc-underline'); underlineBtn.classList.add('active'); underlineBtn.textContent = 'Nonaktifkan';
        }
    })();
    </script>
    <?php
}
add_action('wp_footer', 'aksesibilitas_render_widget');

/* =========================================================================
   61. MODE TERANG / GELAP
   Preferensi disimpan di localStorage & diterapkan otomatis di semua
   halaman lewat wp_footer, supaya konsisten walau pindah halaman.
   Tombolnya sendiri ditaruh manual pakai shortcode [mode_toggle] di
   halaman yang kamu mau (misal Home).
   ========================================================================= */
function darkmode_apply_global() {
    if (is_admin()) return;
    ?>
    <style>
      html.site-dark-mode body { background:#0f1720 !important; color:#e2e8f0 !important; }
      html.site-dark-mode .layanan-wrap, html.site-dark-mode .agenda-wrap, html.site-dark-mode .kepengurusan-wrap,
      html.site-dark-mode .pf-wrap, html.site-dark-mode .ppid-wrap, html.site-dark-mode .tm-wrap,
      html.site-dark-mode .bk-wrap, html.site-dark-mode .gt-wrap, html.site-dark-mode .tt-wrap,
      html.site-dark-mode .wb-wrap, html.site-dark-mode .vm-wrap, html.site-dark-mode .cm-wrap { color:#e2e8f0 !important; }

      html.site-dark-mode .ll-card, html.site-dark-mode .tm-card, html.site-dark-mode .dk-card,
      html.site-dark-mode .ld-box, html.site-dark-mode .ld-info-list, html.site-dark-mode .ld-syarat-box,
      html.site-dark-mode .ppid-info-card, html.site-dark-mode .ppid-dok-card, html.site-dark-mode .ppid-tugas-card,
      html.site-dark-mode .tt-card, html.site-dark-mode .pc-card, html.site-dark-mode .tf-wrap,
      html.site-dark-mode .vm-visi-box, html.site-dark-mode .lk-categories, html.site-dark-mode .ll-grid,
      html.site-dark-mode .bk-list-item, html.site-dark-mode table.agenda-table, html.site-dark-mode table.kepengurusan-table,
      html.site-dark-mode table.layanan-table, html.site-dark-mode .ppid-tentang-box, html.site-dark-mode .ppid-syarat-box {
        background:#1a2430 !important; color:#e2e8f0 !important; border-color:#2a3644 !important;
      }
      html.site-dark-mode table.agenda-table th, html.site-dark-mode table.kepengurusan-table th,
      html.site-dark-mode .ll-card h4, html.site-dark-mode .tm-name, html.site-dark-mode .ppid-info-value,
      html.site-dark-mode .ppid-dok-nama, html.site-dark-mode .dk-card h5, html.site-dark-mode .ld-alur-box {
        color:#f1f5f9 !important; background:#1a2430 !important;
      }
      html.site-dark-mode .ll-card p, html.site-dark-mode .tm-text, html.site-dark-mode .ppid-dok-desc,
      html.site-dark-mode .dk-card p, html.site-dark-mode .bk-list-text p { color:#94a3b8 !important; }
      html.site-dark-mode .tf-field input, html.site-dark-mode .tf-field textarea, html.site-dark-mode .tf-field select {
        background:#0f1720 !important; color:#e2e8f0 !important; border-color:#334155 !important;
      }

      #mode-toggle-btn {
        display: inline-flex; align-items: center; gap: 10px;
        background: #eaf3ee; border: none; border-radius: 40px;
        padding: 10px 18px; cursor: pointer; font-family: Arial, sans-serif;
        font-weight: 700; font-size: 13px; color: #123c24;
      }
      html.site-dark-mode #mode-toggle-btn { background: #1a2430; color: #e2e8f0; }
      #mode-toggle-btn .dashicons { font-size: 18px; }
    </style>
    <script>
    (function(){
        var html = document.documentElement;
        if (localStorage.getItem('site_theme_mode') === 'dark') {
            html.classList.add('site-dark-mode');
        }
    })();
    </script>
    <?php
}
add_action('wp_footer', 'darkmode_apply_global');
add_action('wp_head', 'darkmode_apply_global', 1); // terapkan sedini mungkin biar tidak "kedip"

/* =========================================================================
   62. SHORTCODE [mode_toggle]
   Tombol switch Mode Terang / Gelap. Taruh di halaman Home (atau
   halaman lain manapun) - preferensinya berlaku di semua halaman.
   Cara pakai: [mode_toggle]
   ========================================================================= */
function mode_toggle_shortcode_render() {
    wp_enqueue_style('dashicons');
    $uid = 'mt-' . mt_rand(1000, 9999);
    ob_start();
    ?>
    <button type="button" class="dashicons-before" id="mode-toggle-btn-<?php echo esc_attr($uid); ?>" onclick="modeToggleClick_<?php echo esc_js($uid); ?>()" style="display:inline-flex;align-items:center;gap:10px;background:#eaf3ee;border:none;border-radius:40px;padding:10px 18px;cursor:pointer;font-family:Arial,sans-serif;font-weight:700;font-size:13px;color:#123c24;" id="mode-toggle-btn">
        <span class="dashicons dashicons-lightbulb" id="mode-toggle-icon-<?php echo esc_attr($uid); ?>"></span>
        <span id="mode-toggle-text-<?php echo esc_attr($uid); ?>">Mode Gelap</span>
    </button>
    <script>
    (function(){
        var html = document.documentElement;
        var icon = document.getElementById('mode-toggle-icon-<?php echo esc_js($uid); ?>');
        var text = document.getElementById('mode-toggle-text-<?php echo esc_js($uid); ?>');
        function refresh(){
            var dark = html.classList.contains('site-dark-mode');
            if (icon) icon.className = 'dashicons ' + (dark ? 'dashicons-sun' : 'dashicons-lightbulb');
            if (text) text.textContent = dark ? 'Mode Terang' : 'Mode Gelap';
        }
        window['modeToggleClick_<?php echo esc_js($uid); ?>'] = function(){
            var dark = html.classList.toggle('site-dark-mode');
            localStorage.setItem('site_theme_mode', dark ? 'dark' : 'light');
            refresh();
        };
        refresh();
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('mode_toggle', 'mode_toggle_shortcode_render');


/* =========================================================================
   PROFIL 14 DESA — Fitur baru
   Menyimpan data per-desa: nama desa, nama lurah, foto lurah (Media Library),
   jumlah penduduk pria & wanita, embed Google Maps, link web desa.
   Admin bisa CRUD lewat menu Settings > Profil 14 Desa.
   Shortcode: [profil_desa_list]
   ========================================================================= */

/* --- 1. Buat tabel saat plugin diaktifkan --- */
function profil_desa_install() {
    global $wpdb;
    $table = $wpdb->prefix . 'profil_desa';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        nama_desa   VARCHAR(100)    NOT NULL DEFAULT '',
        nama_lurah  VARCHAR(100)    NOT NULL DEFAULT '',
        foto_lurah  BIGINT UNSIGNED NOT NULL DEFAULT 0,
        pria        INT UNSIGNED    NOT NULL DEFAULT 0,
        wanita      INT UNSIGNED    NOT NULL DEFAULT 0,
        maps_embed  TEXT            NOT NULL DEFAULT '',
        web_desa    VARCHAR(255)    NOT NULL DEFAULT '',
        urutan      INT UNSIGNED    NOT NULL DEFAULT 0,
        PRIMARY KEY (id)
    ) $charset;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    // Seed 14 desa jika tabel masih kosong
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table");
    if ((int)$count === 0) {
        $desa_list = [
            'Kebonagung','Tlogorejo','Karangrejo','Gaji','Grogolan',
            'Undaan Lor','Undaan Kidul','Karanganyar','Ngemplik Wetan',
            'Kedungori','Dempet','Botosengon','Baleromo','Candisari'
        ];
        foreach ($desa_list as $i => $nama) {
            $wpdb->insert($table, [
                'nama_desa' => $nama,
                'urutan'    => $i + 1,
            ]);
        }
    }
}
register_activation_hook(__FILE__, 'profil_desa_install');
// Jalankan juga saat init agar tabel terbentuk meski plugin sudah aktif sebelumnya
add_action('init', function() {
    if (!get_option('profil_desa_db_v1')) {
        profil_desa_install();
        update_option('profil_desa_db_v1', '1');
    }
});

/* --- 2. Admin Menu --- */
add_action('admin_menu', 'profil_desa_add_menu');
function profil_desa_add_menu() {
    add_options_page(
        'Profil 14 Desa',
        'Profil 14 Desa',
        'manage_options',
        'profil-14-desa',
        'profil_desa_admin_page'
    );
}

/* --- 3. Enqueue Media Library di halaman ini --- */
add_action('admin_enqueue_scripts', 'profil_desa_admin_enqueue');
function profil_desa_admin_enqueue($hook) {
    if ($hook !== 'settings_page_profil-14-desa') return;
    wp_enqueue_media();
    wp_enqueue_script('jquery');
    $js = "
    jQuery(function($){
        $(document).on('click','.desa-pilih-foto',function(e){
            e.preventDefault();
            var btn   = $(this);
            var input = btn.siblings('.desa-foto-id');
            var prev  = btn.siblings('.desa-foto-preview');
            var frame = wp.media({ title:'Pilih Foto Lurah', multiple:false, library:{ type:'image' } });
            frame.on('select',function(){
                var att   = frame.state().get('selection').first().toJSON();
                var thumb = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
                input.val(att.id);
                prev.html('<img src=\"'+thumb+'\" style=\"width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;\">');
            });
            frame.open();
        });
        $(document).on('click','.desa-hapus-foto',function(e){
            e.preventDefault();
            var wrap = $(this).closest('td');
            wrap.find('.desa-foto-id').val('0');
            wrap.find('.desa-foto-preview').html('<em style=\"color:#888;\">Belum ada foto.</em>');
        });
    });
    ";
    wp_add_inline_script('jquery', $js);
}

/* --- 4. Handle Save (admin-post) --- */
add_action('admin_post_profil_desa_save', 'profil_desa_handle_save');
function profil_desa_handle_save() {
    if (!current_user_can('manage_options')) wp_die('Tidak diizinkan.');
    check_admin_referer('profil_desa_nonce', 'profil_desa_nonce');
    global $wpdb;
    $table = $wpdb->prefix . 'profil_desa';
    $ids   = array_map('intval', $_POST['desa_id'] ?? []);
    foreach ($ids as $idx => $id) {
        $wpdb->update($table, [
            'nama_desa'  => sanitize_text_field($_POST['nama_desa'][$idx]   ?? ''),
            'nama_lurah' => sanitize_text_field($_POST['nama_lurah'][$idx]  ?? ''),
            'foto_lurah' => intval($_POST['foto_lurah'][$idx] ?? 0),
            'pria'       => intval($_POST['pria'][$idx]       ?? 0),
            'wanita'     => intval($_POST['wanita'][$idx]     ?? 0),
            'maps_embed' => wp_kses_post($_POST['maps_embed'][$idx]         ?? ''),
            'web_desa'   => esc_url_raw($_POST['web_desa'][$idx]            ?? ''),
            'urutan'     => $idx + 1,
        ], ['id' => $id]);
    }
    wp_redirect(admin_url('options-general.php?page=profil-14-desa&updated=1'));
    exit;
}

/* --- 5. Halaman Admin --- */
function profil_desa_admin_page() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $table = $wpdb->prefix . 'profil_desa';
    $rows  = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    $updated = isset($_GET['updated']) && $_GET['updated'] === '1';
    ?>
    <div class="wrap">
        <h1>Profil 14 Desa — Kecamatan Kebonagung</h1>
        <?php if ($updated): ?>
            <div class="notice notice-success is-dismissible"><p>Data desa berhasil disimpan.</p></div>
        <?php endif; ?>
        <p style="color:#555;">Lengkapi data masing-masing desa di bawah ini. Klik <strong>Simpan Semua Data Desa</strong> di bagian bawah setelah selesai mengedit.</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="profil_desa_save">
            <?php wp_nonce_field('profil_desa_nonce', 'profil_desa_nonce'); ?>
            <?php foreach ($rows as $i => $desa):
                $foto_id = (int)$desa->foto_lurah;
                $thumb   = $foto_id ? wp_get_attachment_image_src($foto_id, 'thumbnail') : false;
            ?>
            <div style="background:#fff;border:1px solid #ddd;border-radius:8px;padding:20px 24px;margin-bottom:24px;">
                <h2 style="margin-top:0;color:#125a2a;font-size:16px;">
                    Desa <?php echo ($i+1); ?>
                    <?php if ($desa->nama_desa): ?>&mdash; <?php echo esc_html($desa->nama_desa); ?><?php endif; ?>
                </h2>
                <input type="hidden" name="desa_id[]" value="<?php echo esc_attr($desa->id); ?>">
                <table class="form-table" style="margin-top:0;">
                    <tr>
                        <th style="width:160px;"><label>Nama Desa</label></th>
                        <td><input type="text" name="nama_desa[]" class="regular-text"
                            value="<?php echo esc_attr($desa->nama_desa); ?>"
                            placeholder="Contoh: Kebonagung"></td>
                    </tr>
                    <tr>
                        <th><label>Nama Lurah / Kepala Desa</label></th>
                        <td><input type="text" name="nama_lurah[]" class="regular-text"
                            value="<?php echo esc_attr($desa->nama_lurah); ?>"
                            placeholder="Contoh: Budi Santoso, S.Sos."></td>
                    </tr>
                    <tr>
                        <th><label>Foto Lurah</label></th>
                        <td>
                            <div class="desa-foto-preview" style="margin-bottom:8px;">
                                <?php if ($thumb): ?>
                                    <img src="<?php echo esc_url($thumb[0]); ?>"
                                         style="width:90px;height:110px;object-fit:cover;border-radius:6px;border:1px solid #ccc;">
                                <?php else: ?>
                                    <em style="color:#888;">Belum ada foto.</em>
                                <?php endif; ?>
                            </div>
                            <input type="hidden" name="foto_lurah[]" class="desa-foto-id"
                                   value="<?php echo esc_attr($foto_id); ?>">
                            <button type="button" class="button desa-pilih-foto">Pilih Foto</button>
                            <?php if ($foto_id): ?>
                                <button type="button" class="button desa-hapus-foto" style="margin-left:6px;color:#b32d2e;">Hapus Foto</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Jumlah Penduduk Pria</label></th>
                        <td><input type="number" name="pria[]" min="0"
                            value="<?php echo esc_attr($desa->pria); ?>"
                            placeholder="0" style="width:120px;"></td>
                    </tr>
                    <tr>
                        <th><label>Jumlah Penduduk Wanita</label></th>
                        <td><input type="number" name="wanita[]" min="0"
                            value="<?php echo esc_attr($desa->wanita); ?>"
                            placeholder="0" style="width:120px;"></td>
                    </tr>
                    <tr>
                        <th><label>Embed Google Maps</label></th>
                        <td>
                            <textarea name="maps_embed[]" rows="3" class="large-text"
                                placeholder="Paste URL maps langsung: https://www.google.com/maps/embed?pb=... ATAU kode <iframe ...> lengkap"><?php echo esc_textarea($desa->maps_embed); ?></textarea>
                            <p class="description">Dua cara: (1) Buka Google Maps → Share → Embed a map → salin <strong>URL src-nya saja</strong> (mulai dari https://...), atau (2) salin seluruh kode &lt;iframe&gt;. Keduanya bisa.</p>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Website Desa</label></th>
                        <td><input type="url" name="web_desa[]" class="regular-text"
                            value="<?php echo esc_attr($desa->web_desa); ?>"
                            placeholder="https://desaxxx.desa.id"></td>
                    </tr>
                </table>
            </div>
            <?php endforeach; ?>
            <p>
                <button type="submit" class="button button-primary button-large">Simpan Semua Data Desa</button>
            </p>
        </form>
    </div>
    <?php
}

/* --- 6. Shortcode [profil_desa_list] --- */
add_shortcode('profil_desa_list', 'profil_desa_shortcode');
function profil_desa_shortcode($atts) {
    global $wpdb;
    $table = $wpdb->prefix . 'profil_desa';
    $rows  = $wpdb->get_results("SELECT * FROM $table ORDER BY urutan ASC, id ASC");
    if (empty($rows)) return '<p>Data desa belum tersedia.</p>';

    ob_start(); ?>
    <style>
    .desa-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;margin:28px 0;}
    .desa-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06);transition:box-shadow .2s;}
    .desa-card:hover{box-shadow:0 6px 20px rgba(0,0,0,.12);}
    .desa-card-header{background:linear-gradient(135deg,#125a2a,#1a7a3a);color:#fff;padding:16px 20px;display:flex;align-items:center;gap:14px;}
    .desa-card-num{background:rgba(255,255,255,.2);border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;}
    .desa-card-title{font-size:16px;font-weight:700;line-height:1.2;}
    .desa-card-body{padding:16px 20px;}
    .desa-lurah-row{display:flex;align-items:center;gap:12px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #f0f0f0;}
    .desa-lurah-foto{width:60px;height:72px;object-fit:cover;border-radius:6px;border:2px solid #e2e8f0;flex-shrink:0;}
    .desa-lurah-nofoto{width:60px;height:72px;background:#f3f4f6;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#aaa;font-size:22px;flex-shrink:0;}
    .desa-lurah-info small{display:block;color:#888;font-size:11px;text-transform:uppercase;letter-spacing:.5px;}
    .desa-lurah-info strong{font-size:14px;color:#1a1a1a;}
    .desa-stats{display:flex;gap:12px;margin-bottom:14px;}
    .desa-stat{flex:1;background:#f8fdf9;border:1px solid #d1fae5;border-radius:8px;padding:10px 12px;text-align:center;}
    .desa-stat small{display:block;color:#4b7c5a;font-size:11px;margin-bottom:2px;}
    .desa-stat strong{font-size:17px;color:#125a2a;font-weight:700;}
    .desa-stat-total{background:#ecfdf5;border-color:#6ee7b7;}
    .desa-maps{width:100%;height:160px;border:0;border-radius:8px;margin-bottom:12px;}
    .desa-web-link{display:inline-flex;align-items:center;gap:6px;background:#125a2a;color:#fff!important;padding:7px 14px;border-radius:6px;font-size:13px;text-decoration:none!important;transition:background .2s;}
    .desa-web-link:hover{background:#0e4520;}
    @media(max-width:600px){.desa-grid{grid-template-columns:1fr;}.desa-stats{flex-direction:column;}}
    </style>
    <div class="desa-grid">
    <?php foreach ($rows as $i => $desa):
        $foto_id   = (int)$desa->foto_lurah;
        $foto_url  = $foto_id ? wp_get_attachment_image_src($foto_id, 'medium') : false;
        $total     = (int)$desa->pria + (int)$desa->wanita;
        $has_maps  = !empty(trim($desa->maps_embed));
        $has_web   = !empty(trim($desa->web_desa));
    ?>
    <div class="desa-card">
        <div class="desa-card-header">
            <div class="desa-card-num"><?php echo $i+1; ?></div>
            <div class="desa-card-title">Desa <?php echo esc_html($desa->nama_desa ?: '—'); ?></div>
        </div>
        <div class="desa-card-body">
            <div class="desa-lurah-row">
                <?php if ($foto_url): ?>
                    <img src="<?php echo esc_url($foto_url[0]); ?>" alt="Foto Lurah" class="desa-lurah-foto">
                <?php else: ?>
                    <div class="desa-lurah-nofoto">👤</div>
                <?php endif; ?>
                <div class="desa-lurah-info">
                    <small>Lurah / Kepala Desa</small>
                    <strong><?php echo esc_html($desa->nama_lurah ?: '—'); ?></strong>
                </div>
            </div>
            <?php if ($desa->pria || $desa->wanita || $total): ?>
            <div class="desa-stats">
                <div class="desa-stat">
                    <small>♂ Pria</small>
                    <strong><?php echo number_format_i18n($desa->pria); ?></strong>
                </div>
                <div class="desa-stat">
                    <small>♀ Wanita</small>
                    <strong><?php echo number_format_i18n($desa->wanita); ?></strong>
                </div>
                <div class="desa-stat desa-stat-total">
                    <small>Total</small>
                    <strong><?php echo number_format_i18n($total); ?></strong>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($has_maps): ?>
                <?php
                // Aman: strip semua atribut kecuali src, width, height, allowfullscreen, style untuk iframe
                $maps_raw = trim($desa->maps_embed);
                // Coba ambil src dari kode <iframe> jika ada
                preg_match('/src=["\']([^"\']+)["\']/', $maps_raw, $m);
                if (!empty($m[1])) {
                    // Format: kode <iframe ...> lengkap
                    $maps_src = esc_url($m[1]);
                } elseif (strpos($maps_raw, 'google.com/maps') !== false) {
                    // Format: URL langsung (tanpa <iframe>), bersihkan escape jika ada
                    $maps_src = esc_url(stripslashes($maps_raw));
                } else {
                    $maps_src = '';
                }
                if ($maps_src): ?>
                <iframe class="desa-maps" src="<?php echo $maps_src; ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ($has_web): ?>
                <a href="<?php echo esc_url($desa->web_desa); ?>" target="_blank" rel="noopener" class="desa-web-link">
                    🌐 Website Desa
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

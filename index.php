<?php get_header(); ?>

<?php
$title = get_field('hero_title') ? get_field('hero_title') : 'Next Level Car Detailing';
$subtitle = get_field('hero_subtitle') ? get_field('hero_subtitle') : 'We bring back that showroom shine to your vehicle with premium coatings and interior restoration.';
$bg_image = get_field('hero_bg') ? get_field('hero_bg') : 'https://images.unsplash.com/photo-1607860108855-64acf2078ed9?q=80&w=1200';

$s1_t = get_field('s1_title') ? get_field('s1_title') : 'Ceramic Coating';
$s1_d = get_field('s1_desc') ? get_field('s1_desc') : 'Ultra-durable hydrophobic shield that protects your car paint.';
$s1_p = get_field('s1_price') ? get_field('s1_price') : 'From $499';

$s2_t = get_field('s2_title') ? get_field('s2_title') : 'Deep Interior Restoration';
$s2_d = get_field('s2_desc') ? get_field('s2_desc') : 'Complete steam cleaning, leather conditioning, and stain removal.';
$s2_p = get_field('s2_price') ? get_field('s2_price') : 'From $199';

$s3_t = get_field('s3_title') ? get_field('s3_title') : 'Multi-Stage Paint Correction';
$s3_d = get_field('s3_desc') ? get_field('s3_desc') : 'Professional machine polishing that permanently removes scratches.';
$s3_p = get_field('s3_price') ? get_field('s3_price') : 'From $299';
?>

<!-- Стилі для м'якого темного фону, щоб не плодити класи -->
<style>
    .bg-custom-dark { background-color: #1a1a1a !important; }
    .bg-custom-black { background-color: #121212 !important; }
    .border-custom { border-color: #2a2a2a !important; }
</style>

<!-- HERO SECTION (Пом'якшили оверлей з 0.75 до 0.8 графітового відтінку) -->
<header class="text-white py-5 text-center position-relative" style="background: linear-gradient(rgba(18,18,18,0.8), rgba(18,18,18,0.8)), url('<?php echo esc_url($bg_image); ?>') center/cover no-repeat; padding: 120px 0 !important;">
    <div class="container py-5">
        <h1 class="display-3 fw-extrabold text-uppercase text-warning mb-3"><?php echo esc_html($title); ?></h1>
        <p class="lead text-light max-w-2xl mx-auto mb-5 fs-4" style="max-width: 700px; margin: 0 auto;"><?php echo esc_html($subtitle); ?></p>
        <a href="#book" class="btn btn-warning btn-lg px-5 fw-bold text-uppercase rounded-0 py-3">Book Appointment</a>
    </div>
</header>

<!-- SERVICES SECTION (Тут тепер м'який графітовий колір #1a1a1a) -->
<section id="services" class="py-5 bg-custom-dark text-light">
    <div class="container my-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="text-uppercase fw-bold text-warning display-5">Our Premium Services</h2>
                <p class="text-secondary">Professional detailing packages tailored for your vehicle.</p>
            </div>
        </div>
        
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <!-- Service 1 -->
            <div class="col">
                <div class="card h-100 bg-custom-black text-light border-custom rounded-0 shadow">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3 fs-3"><i class="dashicons dashicons-shield"></i></div>
                        <h4 class="card-title fw-bold text-uppercase"><?php echo esc_html($s1_t); ?></h4>
                        <p class="card-text text-secondary mt-3"><?php echo esc_html($s1_d); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-top border-custom p-4">
                        <span class="text-warning fw-bold fs-4"><?php echo esc_html($s1_p); ?></span>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col">
                <div class="card h-100 bg-custom-black text-light border-custom rounded-0 shadow">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3 fs-3"><i class="dashicons dashicons-admin-appearance"></i></div>
                        <h4 class="card-title fw-bold text-uppercase"><?php echo esc_html($s2_t); ?></h4>
                        <p class="card-text text-secondary mt-3"><?php echo esc_html($s2_d); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-top border-custom p-4">
                        <span class="text-warning fw-bold fs-4"><?php echo esc_html($s2_p); ?></span>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col">
                <div class="card h-100 bg-custom-black text-light border-custom rounded-0 shadow">
                    <div class="card-body p-4">
                        <div class="text-warning mb-3 fs-3"><i class="dashicons dashicons-performance"></i></div>
                        <h4 class="card-title fw-bold text-uppercase"><?php echo esc_html($s3_t); ?></h4>
                        <p class="card-text text-secondary mt-3"><?php echo esc_html($s3_d); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-top border-custom p-4">
                        <span class="text-warning fw-bold fs-4"><?php echo esc_html($s3_p); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="book" class="py-5 bg-custom-black text-light border-top border-custom" style="margin-bottom: 0 !important; padding-bottom: 80px !important;">
    <div class="container pt-5 pb-0"> <!-- Замінено my-5 на pt-5 pb-0, щоб не було марджинів знизу -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-custom-dark p-5 border border-custom shadow">
                    <div class="text-center mb-5">
                        <h2 class="text-uppercase fw-bold text-warning display-6">Book Your Studio Slot</h2>
                        <p class="text-secondary">Leave your details below, and our master detailer will contact you shortly.</p>
                    </div>
                    
                    <?php echo do_shortcode('[contact-form-7 id="61c8146" title="Detailing Booking Form"]'); ?>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
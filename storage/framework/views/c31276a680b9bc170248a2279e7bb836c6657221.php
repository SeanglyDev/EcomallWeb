<?php if(isset($home_section_categories) && count($home_section_categories) > 0): ?>
    <?php $__currentLoopData = $home_section_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section_category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $section_products = filter_products(
                \App\Models\Product::where('category_id', $section_category->id)->latest()
            )->limit(12)->get();
            $section_id = 'section_category_' . $section_category->id;
            $section_name = $section_category->getTranslation('name');
        ?>

        <?php if(count($section_products) > 0): ?>
            <section class="mb-2 mb-md-3 mt-2 mt-md-3">
                <div class="container">
                    <div class="d-flex mb-2 mb-md-3 align-items-baseline justify-content-between">
                        <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                            <span><?php echo e($section_name); ?></span>
                        </h3>
                        <div class="d-flex align-items-center">
                            <a type="button" class="arrow-prev slide-arrow link-disable text-secondary mr-2" onclick="clickToSlide('slick-prev','<?php echo e($section_id); ?>')"><i class="las la-angle-left fs-20 fw-600"></i></a>
                            <a class="text-blue fs-12 fw-700 hov-text-primary mx-2" href="<?php echo e(route('products.category', $section_category->slug)); ?>"><?php echo e(translate('View All')); ?></a>
                            <a type="button" class="arrow-next slide-arrow text-secondary ml-2" onclick="clickToSlide('slick-next','<?php echo e($section_id); ?>')"><i class="las la-angle-right fs-20 fw-600"></i></a>
                        </div>
                    </div>

                    <div id="<?php echo e($section_id); ?>" class="px-sm-3">
                        <div class="aiz-carousel arrow-none sm-gutters-16" data-items="6" data-xl-items="5" data-lg-items="4" data-md-items="3" data-sm-items="2" data-xs-items="2" data-arrows="true" data-infinite="false">
                            <?php $__currentLoopData = $section_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-box px-3 position-relative has-transition">
                                    <?php echo $__env->make('frontend.partials.product_box_1', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/partials/category_product_sections.blade.php ENDPATH**/ ?>
<?php $__env->startSection('content'); ?>
<section class="mb-4 pt-4">
    <div class="container sm-px-0 pt-2">
        <div class="row">
            <div class="col-12">

                
                <ul class="breadcrumb bg-transparent py-0 px-1 mb-3">
                    <li class="breadcrumb-item opacity-50 hov-opacity-100">
                        <a class="text-reset" href="<?php echo e(route('home')); ?>"><?php echo e(translate('Home')); ?></a>
                    </li>
                    <li class="breadcrumb-item opacity-50 hov-opacity-100">
                        <a class="text-reset" href="<?php echo e(route('search')); ?>"><?php echo e(translate('All Categories')); ?></a>
                    </li>
                    <li class="breadcrumb-item opacity-50 hov-opacity-100">
                        <a class="text-reset" href="<?php echo e(route('products.category', $category->slug)); ?>">
                            <?php echo e($category->getTranslation('name')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item fw-700 text-dark">
                        <?php echo e($sub->name); ?>

                    </li>
                </ul>

                <h1 class="fs-20 fs-md-24 fw-700 text-dark mb-4"><?php echo e($sub->name); ?></h1>

                
                <div class="row gutters-16 row-cols-xxl-5 row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-2">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col mt-4 z-1">
                            <?php echo $__env->make('frontend.'.get_setting('homepage_select').'.partials.product_box_1', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12 text-center py-5">
                            <p class="text-muted"><?php echo e(translate('No products found in this subcategory')); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="aiz-pagination mt-4">
                    <?php echo e($products->appends(request()->input())->links()); ?>

                </div>

            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/subcategory_listing.blade.php ENDPATH**/ ?>
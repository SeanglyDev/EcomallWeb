



<?php
    $meta_title       = $category->meta_title;
    $meta_description = $category->meta_description;
?>

<?php $__env->startSection('meta_title'); ?><?php echo e($meta_title); ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('meta_description'); ?><?php echo e($meta_description); ?><?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="mb-4 pt-4">

    <style>
    .sub-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 12px;
        padding: 16px 0;
    }
    @media (max-width: 992px) { .sub-grid { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 576px)  { .sub-grid { grid-template-columns: repeat(3, 1fr); } }

    .sub-card {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-start;
        text-decoration: none;
        padding: 14px;
        border-radius: 16px;
        background: #fff;
        border: 1.5px solid #e8e8e8;
        min-height: 110px;

        transition:
            transform 0.35s cubic-bezier(.22,1,.36,1),
            box-shadow 0.35s ease,
            border-color 0.35s ease;
    }

    .sub-card:hover {
        border-color: #b0c8e8;
        box-shadow: 0 18px 35px rgba(0,0,0,.10);
        transform: translateY(-5px);
    }
    .sub-card.active {
        background: #EBF4FF;
        border-color: #378ADD;
    }
    .sub-card.active .sub-name  { color: #185FA5; }
    .sub-card.active .sub-count { color: #378ADD; }

    .icon-wrap {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .sub-text    { margin-top: 10px; }
    .sub-name    { font-size: 13px; font-weight: 600; color: #1a1a1a; line-height: 1.3; margin-bottom: 1px; }
    .sub-count   { font-size: 11px; color: #888; }

    .badge-popular {
        position: absolute;
        top: -9px; left: 12px;
        background: #378ADD;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .05em;
        padding: 2px 9px;
        border-radius: 20px;
        white-space: nowrap;
        text-transform: uppercase;
    }
    </style>


    <div class="container sm-px-0 pt-2">
        <form id="search-form"
            action="<?php echo e(route('products.category', $category->slug)); ?>"
            method="GET">

            
            <?php if(request('subcategory')): ?>
                <input type="hidden" name="subcategory" value="<?php echo e(request('subcategory')); ?>">
            <?php endif; ?>
            <div class="row">

                
                <div class="col-xl-3">
                    <div class="aiz-filter-sidebar collapse-sidebar-wrap sidebar-xl sidebar-right z-1035">
                        <div class="overlay overlay-fixed dark c-pointer"
                            data-toggle="class-toggle"
                            data-target=".aiz-filter-sidebar"
                            data-same=".filter-sidebar-thumb">
                        </div>
                        <div class="collapse-sidebar c-scrollbar-light text-left">

                            <div class="d-flex d-xl-none justify-content-between align-items-center pl-3 border-bottom">
                                <h3 class="h6 mb-0 fw-600"><?php echo e(translate('Filters')); ?></h3>
                                <button type="button" class="btn btn-sm p-2 filter-sidebar-thumb"
                                    data-toggle="class-toggle" data-target=".aiz-filter-sidebar">
                                    <i class="las la-times la-2x"></i>
                                </button>
                            </div>

                            
                            <div class="bg-white border mb-3">
                                <div class="fs-16 fw-700 p-3">
                                    <a href="#collapse_sub"
                                        class="dropdown-toggle filter-section text-dark d-flex align-items-center justify-content-between"
                                        data-toggle="collapse">
                                        <?php echo e(translate('Subcategories')); ?>

                                    </a>
                                </div>
                               <div class="collapse show" id="collapse_sub">
                                    <ul class="p-3 mb-0 list-unstyled">

                                        <li class="mb-3">
                                            <a class="text-reset fs-14 fw-600 hov-text-primary"
                                                href="<?php echo e(route('search')); ?>">
                                                <i class="las la-angle-left"></i>
                                                <?php echo e(translate('All Categories')); ?>

                                            </a>
                                        </li>

                                        <li class="mb-3 fw-600 text-dark fs-14">
                                            <?php echo e($category->getTranslation('name')); ?>

                                        </li>

                                        <?php $__currentLoopData = $category->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="ml-4 mb-3">

                                                <a href="<?php echo e(route('products.category', $category->slug)); ?>?<?php echo e(http_build_query(array_merge(request()->query(), ['subcategory' => $sub->slug]))); ?>"
                                                    class="fs-14 hov-text-primary <?php echo e(request('subcategory') == $sub->slug ? 'text-primary fw-700' : 'text-reset'); ?>">

                                                    <?php if(request('subcategory') == $sub->slug): ?>
                                                        <i class="las la-angle-right"></i>
                                                    <?php endif; ?>

                                                    <?php echo e($sub->name); ?>

                                                </a>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </ul>
                                </div>
                            </div>

                            
                            <div class="bg-white border mb-3">
                                <div class="fs-16 fw-700 p-3"><?php echo e(translate('Price range')); ?></div>
                                <div class="p-3 mr-3">
                                    <div class="aiz-range-slider">
                                        <div id="input-slider-range"
                                            data-range-value-min="<?php echo e($product_count < 1 ? 0 : $product_min_unit_price); ?>"
                                            data-range-value-max="<?php echo e($product_count < 1 ? 0 : $product_max_unit_price); ?>">
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-6">
                                                <span class="range-slider-value value-low fs-14 fw-600 opacity-70"
                                                    data-range-value-low="<?php echo e($min_price ?? $products->min('unit_price') ?? 0); ?>"
                                                    id="input-slider-range-value-low"></span>
                                            </div>
                                            <div class="col-6 text-right">
                                                <span class="range-slider-value value-high fs-14 fw-600 opacity-70"
                                                    data-range-value-high="<?php echo e($max_price ?? $products->max('unit_price') ?? 0); ?>"
                                                    id="input-slider-range-value-high"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="min_price" value="">
                                <input type="hidden" name="max_price" value="">
                            </div>

                            
                            <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#"
                                            class="dropdown-toggle text-dark filter-section collapsed d-flex align-items-center justify-content-between"
                                            data-toggle="collapse"
                                            data-target="#collapse_<?php echo e(str_replace(' ', '_', $attribute->name)); ?>">
                                            <?php echo e($attribute->getTranslation('name')); ?>

                                        </a>
                                    </div>
                                    <?php
                                        $show = '';
                                        foreach ($attribute->attribute_values as $av) {
                                            if (in_array($av->value, $selected_attribute_values)) {
                                                $show = 'show';
                                            }
                                        }
                                    ?>
                                    <div class="collapse <?php echo e($show); ?>"
                                        id="collapse_<?php echo e(str_replace(' ', '_', $attribute->name)); ?>">
                                        <div class="p-3 aiz-checkbox-list">
                                            <?php $__currentLoopData = $attribute->attribute_values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $av): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <label class="aiz-checkbox mb-3">
                                                    <input type="checkbox"
                                                        name="selected_attribute_values[]"
                                                        value="<?php echo e($av->value); ?>"
                                                        <?php if(in_array($av->value, $selected_attribute_values)): ?> checked <?php endif; ?>
                                                        onchange="filter()">
                                                    <span class="aiz-square-check"></span>
                                                    <span class="fs-14 fw-400 text-dark"><?php echo e($av->value); ?></span>
                                                </label>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            
                            <?php if(get_setting('color_filter_activation')): ?>
                                <div class="bg-white border mb-3">
                                    <div class="fs-16 fw-700 p-3">
                                        <a href="#"
                                            class="dropdown-toggle text-dark filter-section collapsed d-flex align-items-center justify-content-between"
                                            data-toggle="collapse" data-target="#collapse_color">
                                            <?php echo e(translate('Filter by color')); ?>

                                        </a>
                                    </div>
                                    <div class="collapse <?php if($selected_color): ?> show <?php endif; ?>" id="collapse_color">
                                        <div class="p-3 aiz-radio-inline">
                                            <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <label class="aiz-megabox pl-0 mr-2"
                                                    data-toggle="tooltip"
                                                    data-title="<?php echo e($color->name); ?>">
                                                    <input type="radio"
                                                        name="color"
                                                        value="<?php echo e($color->code); ?>"
                                                        onchange="filter()"
                                                        <?php if($selected_color == $color->code): ?> checked <?php endif; ?>>
                                                    <span class="aiz-megabox-elem rounded d-flex align-items-center justify-content-center p-1 mb-2">
                                                        <span class="size-30px d-inline-block rounded"
                                                            style="background: <?php echo e($color->code); ?>;"></span>
                                                    </span>
                                                </label>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

                
                <div class="col-xl-9">

                    
                    <ul class="breadcrumb bg-transparent py-0 px-1">
                        <li class="breadcrumb-item opacity-50 hov-opacity-100">
                            <a class="text-reset" href="<?php echo e(route('home')); ?>"><?php echo e(translate('Home')); ?></a>
                        </li>
                        
                        <?php if($category->parent_id != null && $category->parent_id != 0): ?>
                            <li class="breadcrumb-item opacity-50 hov-opacity-100">
                                <a class="text-reset"
                                    href="<?php echo e(route('products.category', $category->parentCategory->slug)); ?>">
                                    <?php echo e($category->parentCategory->getTranslation('name')); ?>

                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item fw-700 text-dark">
                            <?php echo e($category->getTranslation('name')); ?>

                        </li>
                    </ul>

                    
                    <div class="text-left mb-3">
                        <div class="row gutters-5 flex-wrap align-items-center">
                            <div class="col-lg col-10">
                                <h1 class="fs-20 fs-md-24 fw-700 text-dark">
                                    <?php echo e($category->getTranslation('name')); ?>

                                </h1>
                            </div>

                        </div>
                    </div>

                    <div class="sub-grid">
                        <?php $__currentLoopData = $category->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isActive = request('subcategory') == $sub->slug;
                                $url = route('products.category', $category->slug)
                                    . '?' . http_build_query(array_merge(request()->query(), ['subcategory' => $sub->slug]));
                                $sub_image = null;
                                if (!empty($sub->image)) {
                                    $sub_image = filter_var($sub->image, FILTER_VALIDATE_URL)
                                        ? $sub->image
                                        : uploaded_asset($sub->image);
                                }
                            ?>
                            <a href="<?php echo e($url); ?>" class="sub-card <?php echo e($isActive ? 'active' : ''); ?>">

                                <?php if($sub->is_popular): ?>
                                    <span class="badge-popular">Popular</span>
                                <?php endif; ?>

                                <div class="icon-wrap" style="background: <?php echo e($sub->icon_bg ?? '#F3F3F3'); ?>">
                                    <?php if($sub_image): ?>
                                        <img src="<?php echo e($sub_image); ?>" alt="<?php echo e($sub->name); ?>"
                                            style="width:24px;height:24px;object-fit:contain;">
                                    <?php else: ?>
                                        <i class="ti ti-package" style="color:#888;font-size:20px" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </div>

                                <div class="sub-text">
                                    <div class="sub-name"><?php echo e($sub->name); ?></div>
                                    <div class="sub-count"><?php echo e($sub->products_count); ?> <?php echo e(translate('products')); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div id="products-section" style="border-top: 1px solid #e9e9e9; margin-bottom: 16px">

                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                        
                        <h1 class="mb-0 fs-20 fw-700">
                            <?php echo e(translate('Products')); ?>

                        </h1>

                        
                        <div class="d-flex align-items-center gap-2">

                            
                            <div class="d-xl-none mr-4">

                                <button type="button"
                                    class="btn btn-icon p-0"
                                    data-toggle="class-toggle"
                                    data-target=".aiz-filter-sidebar">
                                    <i class="la la-filter la-2x"></i>
                                </button>
                                <?php echo e(translate('or')); ?>

                            </div>

                            
                            <div style="min-width: 180px;">
                                <select class="form-control form-control-sm aiz-selectpicker rounded-0"
                                    name="sort_by" onchange="filter()">
                                    <option value=""><?php echo e(translate('Sort by')); ?></option>
                                    <option value="newest"     <?php if($sort_by == 'newest'): ?> selected <?php endif; ?>><?php echo e(translate('Newest')); ?></option>
                                    <option value="oldest"     <?php if($sort_by == 'oldest'): ?> selected <?php endif; ?>><?php echo e(translate('Oldest')); ?></option>
                                    <option value="price-asc"  <?php if($sort_by == 'price-asc'): ?> selected <?php endif; ?>><?php echo e(translate('Price low to high')); ?></option>
                                    <option value="price-desc" <?php if($sort_by == 'price-desc'): ?> selected <?php endif; ?>><?php echo e(translate('Price high to low')); ?></option>
                                </select>
                            </div>

                        </div>
                    </div>


                    
                    <?php if($category->childrenCategories->isNotEmpty()): ?>
                        <div class="mb-4">
                            <h2 class="fs-16 fw-700 mb-3"><?php echo e(translate('Subcategories')); ?></h2>
                            <div class="row gutters-10 row-cols-xxl-6 row-cols-xl-4 row-cols-lg-4 row-cols-md-3 row-cols-3">
                                <?php $__currentLoopData = $category->childrenCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $sub_image = null;
                                        $sub_image_id = $sub->icon ?? $sub->image ?? null;
                                        if (!empty($sub_image_id)) {
                                            $sub_image = filter_var($sub_image_id, FILTER_VALIDATE_URL)
                                                ? $sub_image_id
                                                : uploaded_asset($sub_image_id);
                                        }
                                    ?>
                                    <div class="col mb-3">
                                        <a href="<?php echo e(route('products.category', $category->slug)); ?>?subcategory=<?php echo e($sub->slug); ?>"
                                            class="d-block text-center p-3 bg-white border hov-shadow-out has-transition">
                                            <?php if($sub_image): ?>
                                                <img src="<?php echo e($sub_image); ?>"
                                                    alt="<?php echo e($sub->getTranslation('name')); ?>"
                                                    class="img-fluid mb-2"
                                                    style="max-height: 50px; object-fit: contain;">
                                            <?php endif; ?>
                                            <a href="<?php echo e(route('products.category', $category->slug)); ?>?subcategory=<?php echo e($sub->slug); ?>"
                                                class="d-block text-center p-3 bg-white border hov-shadow-out has-transition">
                                        </a>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <div class="px-3">
                        <div class="row gutters-16 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-4 row-cols-md-3 row-cols-2 ">
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="col has-transition z-1 mt-4">
                                    <?php echo $__env->make('frontend.'.get_setting('homepage_select').'.partials.product_box_1', ['product' => $product], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-12 text-center py-5">
                                    <p class="text-muted"><?php echo e(translate('No products found')); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aiz-pagination mt-4">
                        <?php echo e($products->appends(request()->input())->links()); ?>

                    </div>

                </div>
            </div>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    function filter() {
        $('#search-form').submit();
    }

    function rangefilter(arg) {
        $('input[name=min_price]').val(arg[0]);
        $('input[name=max_price]').val(arg[1]);
        filter();
    }

    // Mobile only scroll to products
    $(document).ready(function () {

        if (window.innerWidth < 768) {

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('subcategory')) {

                $('html, body').animate({
                    scrollTop: $('#products-section').offset().top - 10
                }, 400);

            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/category_listing.blade.php ENDPATH**/ ?>
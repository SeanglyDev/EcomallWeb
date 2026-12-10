<div class="aiz-category-menu bg-white rounded-0 border-top" id="category-sidebar" style="width:270px;">
    <ul class="list-unstyled categories no-scrollbar mb-0 text-left">
        <?php
            $placeholder_image = static_asset('assets/img/placeholder.jpg');
            $category_image_url = function ($image) use ($placeholder_image) {
                if (empty($image)) {
                    return $placeholder_image;
                }

                if (filter_var($image, FILTER_VALIDATE_URL)) {
                    return $image;
                }

                return is_numeric($image) ? uploaded_asset($image) : my_asset($image);
            };
        ?>
       <?php $__currentLoopData = \App\Models\Category::with('subcategories')->where('parent_id', 0)->where('is_home', 1)->orderBy('order_level', 'desc')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $category_name = $category->getTranslation('name');
                $category_icon = $category_image_url($category->icon);
            ?>
            <li class="category-nav-element border border-top-0" data-id="<?php echo e($category->id); ?>">
                <a href="<?php echo e(route('products.category', $category->slug)); ?>"
                    class="text-truncate text-dark px-4 fs-14 d-block hov-column-gap-1">
                    <img class="cat-image mr-2" src="<?php echo e($category_icon); ?>" width="16" alt="<?php echo e($category_name); ?>"
                        onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
                    <span class="cat-name has-transition"><?php echo e($category_name); ?></span>
                </a>

                <?php if($category->subcategories->count()): ?>
                    <ul class="list-unstyled mb-2">
                        <?php $__currentLoopData = $category->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $subcategory_image = $category_image_url($subcategory->image);
                            ?>
                            <li>
                                <a href="<?php echo e(route('products.subcategory', [$category->slug, $subcategory->slug])); ?>"
                                    class="text-truncate text-dark pl-5 pr-4 py-2 fs-13 d-block hov-bg-soft-primary">
                                    <img class="cat-image mr-2" src="<?php echo e($subcategory_image); ?>" width="16" alt="<?php echo e($subcategory->name); ?>"
                                        onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
                                    <?php echo e($subcategory->getTranslation('name')); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>

            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/classic/partials/category_menu.blade.php ENDPATH**/ ?>
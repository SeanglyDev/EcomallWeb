

<?php $__env->startSection('content'); ?>
    <section class="ecm-news-page pb-5">
        <div class="container">
            <div class="ecm-news-hero">
                <div>
                    <div class="ecm-news-kicker"><?php echo e(translate('EcoMall News')); ?></div>
                    <h1><?php echo e(translate('News')); ?></h1>
                    <p><?php echo e(translate('Latest updates, stories, and helpful articles from EcoMall.')); ?></p>
                </div>
                <ul class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item has-transition">
                        <a class="text-reset" href="<?php echo e(route('home')); ?>"><?php echo e(translate('Home')); ?></a>
                    </li>
                    <li class="text-dark fw-600 breadcrumb-item"><?php echo e(translate('News')); ?></li>
                </ul>
            </div>

            <div class="row gutters-16">
                <div class="col-xl-9 order-xl-1">
                    <div class="d-xl-none mb-3 text-right">
                        <button type="button" class="btn ecm-news-filter-btn" data-toggle="class-toggle" data-target=".aiz-filter-sidebar">
                            <i class="la la-filter"></i>
                            <span><?php echo e(translate('Filters')); ?></span>
                        </button>
                    </div>

                    <div class="ecm-news-grid">
                        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="ecm-news-card hov-scale-img">
                                <a href="<?php echo e(url("blog").'/'. $blog->slug); ?>" class="ecm-news-card-img text-reset d-block overflow-hidden">
                                    <img src="<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>"
                                        data-src="<?php echo e(uploaded_asset($blog->banner)); ?>"
                                        alt="<?php echo e($blog->title); ?>"
                                        class="img-fit lazyload h-100 has-transition">
                                </a>
                                <div class="ecm-news-card-body">
                                    <div class="ecm-news-meta">
                                        <span><?php echo e(date('M d, Y',strtotime($blog->created_at))); ?></span>
                                        <?php if($blog->category != null): ?>
                                            <span><?php echo e($blog->category->category_name); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h2 class="ecm-news-card-title text-truncate-2">
                                        <a href="<?php echo e(url("blog").'/'. $blog->slug); ?>" class="text-reset hov-text-primary" title="<?php echo e($blog->title); ?>">
                                            <?php echo e($blog->title); ?>

                                        </a>
                                    </h2>
                                    <p class="ecm-news-card-copy text-truncate-3" title="<?php echo e($blog->short_description); ?>">
                                        <?php echo e($blog->short_description); ?>

                                    </p>
                                    <a href="<?php echo e(url("blog").'/'. $blog->slug); ?>" class="ecm-news-read-link">
                                        <?php echo e(translate('Read Full Blog')); ?>

                                        <i class="las la-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="aiz-pagination mt-4">
                        <?php echo e($blogs->links()); ?>

                    </div>
                </div>

                <div class="col-xl-3">
                    <form class="mb-4" id="search-form" action="" method="GET">
                        <div class="aiz-filter-sidebar collapse-sidebar-wrap sidebar-xl sidebar-right z-1035">
                            <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" data-same=".filter-sidebar-thumb"></div>
                            <div class="collapse-sidebar c-scrollbar-light text-left" style="overflow-y: auto;">
                                <div class="d-flex d-xl-none justify-content-between align-items-center pl-3 border-bottom">
                                    <h3 class="h6 mb-0 fw-600"><?php echo e(translate('Filters')); ?></h3>
                                    <button type="button" class="btn btn-sm p-2 filter-sidebar-thumb" data-toggle="class-toggle" data-target=".aiz-filter-sidebar">
                                        <i class="las la-times la-2x"></i>
                                    </button>
                                </div>

                                <div class="ecm-news-side-card mb-3 mt-3 mx-3 mt-xl-0 mx-xl-0">
                                    <h3><?php echo e(translate('search')); ?></h3>
                                    <div class="input-group w-100 ecm-news-search">
                                        <input type="text" class="fs-14 flex-grow-1" name="search" value="<?php echo e($search); ?>" placeholder="<?php echo e(translate('search')); ?>" autocomplete="off">
                                        <div class="input-group-append">
                                            <button class="btn" type="submit">
                                                <i class="la la-search la-flip-horizontal"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="ecm-news-side-card mb-3 mx-3 mx-xl-0">
                                    <h3><?php echo e(translate('Categories')); ?></h3>
                                    <div class="aiz-checkbox-list">
                                        <?php $__currentLoopData = get_all_blog_categories(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="aiz-checkbox ecm-news-checkbox">
                                                <input
                                                    type="checkbox"
                                                    name="selected_categories[]"
                                                    value="<?php echo e($category->slug); ?>" <?php if(in_array($category->slug, $selected_categories)): ?> checked <?php endif; ?>
                                                    onchange="filter()"
                                                >
                                                <span class="aiz-square-check"></span>
                                                <span class="fs-14 fw-400 text-dark has-transition hov-text-primary"><?php echo e($category->category_name); ?></span>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="ecm-news-side-card">
                        <h3><?php echo e(translate('Recent Posts')); ?></h3>
                        <div class="row">
                            <?php $__currentLoopData = $recent_blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recent_blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-xl-12 col-lg-4 col-sm-6 mb-3 hov-scale-img">
                                    <div class="ecm-news-recent-item">
                                        <a href="<?php echo e(url("blog").'/'. $recent_blog->slug); ?>" class="ecm-news-recent-img text-reset d-block overflow-hidden">
                                            <img src="<?php echo e(static_asset('assets/img/placeholder-rect.jpg')); ?>"
                                                data-src="<?php echo e(uploaded_asset($recent_blog->banner)); ?>"
                                                alt="<?php echo e($recent_blog->title); ?>"
                                                class="img-fit lazyload h-100 has-transition">
                                        </a>
                                        <div>
                                            <h2 class="ecm-news-recent-title text-truncate-2">
                                                <a href="<?php echo e(url("blog").'/'. $recent_blog->slug); ?>" class="text-reset hov-text-primary" title="<?php echo e($recent_blog->title); ?>">
                                                    <?php echo e($recent_blog->title); ?>

                                                </a>
                                            </h2>
                                            <div class="ecm-news-meta ecm-news-meta-small">
                                                <span><?php echo e(date('M d, Y',strtotime($recent_blog->created_at))); ?></span>
                                                <?php if($recent_blog->category != null): ?>
                                                    <span><?php echo e($recent_blog->category->category_name); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        function filter(){
            $('#search-form').submit();
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/blog/listing.blade.php ENDPATH**/ ?>
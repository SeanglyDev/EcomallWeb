
<?php $__env->startSection('content'); ?>

<div class="row">
	<div class="col-xl-10 mx-auto">
		<h6 class="fw-600"><?php echo e(translate('Home Banners')); ?></h6>

		
		<div class="card">
			<div class="card-header">
				<h6 class="mb-0"><?php echo e(translate('Main Slider')); ?></h6>
			</div>
			<div class="card-body">
				<div class="alert alert-info">
					<?php echo e(translate('Minimum 664 px or higher X 490px')); ?>.
				</div>
				<table class="table aiz-table mb-4">
					<thead>
						<tr>
							<th data-breakpoints="lg">#</th>
							<th><?php echo e(translate('Image')); ?></th>
							<th><?php echo e(translate('Link')); ?></th>
							<th data-breakpoints="lg"><?php echo e(translate('Status')); ?></th>
							<th class="text-right"><?php echo e(translate('Options')); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php $__empty_1 = true; $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<tr>
								<td><?php echo e($key + 1); ?></td>
								<td><img src="<?php echo e(uploaded_asset($banner->image)); ?>" alt="banner" class="h-50px"></td>
								<td><?php echo e($banner->link); ?></td>
								<td>
									<label class="aiz-switch aiz-switch-success mb-0">
										<input onchange="update_banner_status(this)" value="<?php echo e($banner->id); ?>" type="checkbox" <?php if($banner->status == 1): ?> checked <?php endif; ?>>
										<span class="slider round"></span>
									</label>
								</td>
								<td class="text-right">
									<a href="#" class="btn btn-square btn-soft-primary btn-sm" data-toggle="modal" data-target="#edit-banner-<?php echo e($banner->id); ?>">
										<i class="la la-edit"></i>
									</a>
									<a href="<?php echo e(route('banners.destroy', $banner->id)); ?>" class="btn btn-square btn-soft-danger btn-sm confirm-delete" data-href="<?php echo e(route('banners.destroy', $banner->id)); ?>">
										<i class="la la-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
							<tr>
								<td colspan="5" class="text-center"><?php echo e(translate('No banner added yet')); ?></td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>

				<form action="<?php echo e(route('banners.store')); ?>" method="POST" enctype="multipart/form-data">
					<?php echo csrf_field(); ?>
					<input type="hidden" name="position" value="slider">
					<div class="row gutters-5">
						<div class="col-md-5">
							<div class="form-group">
								<div class="input-group" data-toggle="aizuploader" data-type="image">
									<div class="input-group-prepend">
										<div class="input-group-text bg-soft-secondary font-weight-medium"><?php echo e(translate('Browse')); ?></div>
									</div>
									<div class="form-control file-amount"><?php echo e(translate('Choose File')); ?></div>
									<input type="hidden" name="image" class="selected-files">
								</div>
								<div class="file-preview box sm"></div>
							</div>
						</div>
						<div class="col-md">
							<div class="form-group">
								<input type="text" class="form-control" placeholder="http://" name="link">
							</div>
						</div>
						<div class="col-md-auto">
							<button type="submit" class="btn btn-soft-secondary btn-sm"><?php echo e(translate('Add New')); ?></button>
						</div>
					</div>
				</form>
			</div>
		</div>

		
		<div class="card">
			<div class="card-header">
				<h6 class="mb-0"><?php echo e(translate('Side Banners (Max 2)')); ?></h6>
			</div>
			<div class="card-body">
				<table class="table aiz-table mb-4">
					<thead>
						<tr>
							<th data-breakpoints="lg">#</th>
							<th><?php echo e(translate('Image')); ?></th>
							<th><?php echo e(translate('Link')); ?></th>
							<th data-breakpoints="lg"><?php echo e(translate('Status')); ?></th>
							<th class="text-right"><?php echo e(translate('Options')); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php $__empty_1 = true; $__currentLoopData = $side_boxes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<tr>
								<td><?php echo e($key + 1); ?></td>
								<td><img src="<?php echo e(uploaded_asset($banner->image)); ?>" alt="banner" class="h-50px"></td>
								<td><?php echo e($banner->link); ?></td>
								<td>
									<label class="aiz-switch aiz-switch-success mb-0">
										<input onchange="update_banner_status(this)" value="<?php echo e($banner->id); ?>" type="checkbox" <?php if($banner->status == 1): ?> checked <?php endif; ?>>
										<span class="slider round"></span>
									</label>
								</td>
								<td class="text-right">
									<a href="#" class="btn btn-square btn-soft-primary btn-sm" data-toggle="modal" data-target="#edit-banner-<?php echo e($banner->id); ?>">
										<i class="la la-edit"></i>
									</a>
									<a href="<?php echo e(route('banners.destroy', $banner->id)); ?>" class="btn btn-square btn-soft-danger btn-sm confirm-delete" data-href="<?php echo e(route('banners.destroy', $banner->id)); ?>">
										<i class="la la-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
							<tr>
								<td colspan="5" class="text-center"><?php echo e(translate('No banner added yet')); ?></td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>

				<?php if($side_boxes->count() < 2): ?>
					<form action="<?php echo e(route('banners.store')); ?>" method="POST" enctype="multipart/form-data">
						<?php echo csrf_field(); ?>
						<input type="hidden" name="position" value="side_box">
						<div class="row gutters-5">
							<div class="col-md-5">
								<div class="form-group">
									<div class="input-group" data-toggle="aizuploader" data-type="image">
										<div class="input-group-prepend">
											<div class="input-group-text bg-soft-secondary font-weight-medium"><?php echo e(translate('Browse')); ?></div>
										</div>
										<div class="form-control file-amount"><?php echo e(translate('Choose File')); ?></div>
										<input type="hidden" name="image" class="selected-files">
									</div>
									<div class="file-preview box sm"></div>
								</div>
							</div>
							<div class="col-md">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="http://" name="link">
								</div>
							</div>
							<div class="col-md-auto">
								<button type="submit" class="btn btn-soft-secondary btn-sm"><?php echo e(translate('Add New')); ?></button>
							</div>
						</div>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('modal'); ?>
	<?php $__currentLoopData = $sliders->merge($side_boxes); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<div id="edit-banner-<?php echo e($banner->id); ?>" class="modal fade" role="dialog">
			<div class="modal-dialog modal-dialog-centered modal-dialog-zoom" role="document">
				<div class="modal-content">
					<div class="modal-header bord-btm">
						<h4 class="modal-title h6"><?php echo e(translate('Edit Banner')); ?></h4>
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
					</div>
					<form action="<?php echo e(route('banners.update', $banner->id)); ?>" method="POST" enctype="multipart/form-data">
						<?php echo csrf_field(); ?>
						<?php echo method_field('PUT'); ?>
						<div class="modal-body">
							<div class="form-group">
								<label><?php echo e(translate('Image')); ?></label>
								<div class="input-group" data-toggle="aizuploader" data-type="image">
									<div class="input-group-prepend">
										<div class="input-group-text bg-soft-secondary font-weight-medium"><?php echo e(translate('Browse')); ?></div>
									</div>
									<div class="form-control file-amount"><?php echo e(translate('Choose File')); ?></div>
									<input type="hidden" name="image" value="<?php echo e($banner->image); ?>" class="selected-files">
								</div>
								<div class="file-preview box sm"></div>
							</div>
							<div class="form-group">
								<label><?php echo e(translate('Link')); ?></label>
								<input type="text" class="form-control" placeholder="http://" name="link" value="<?php echo e($banner->link); ?>">
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-styled btn-base-3" data-dismiss="modal">
								<?php echo e(translate('Close')); ?>

							</button>
							<button type="submit" class="btn btn-primary btn-styled btn-base-1">
								<?php echo e(translate('Save')); ?>

							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

	<?php echo $__env->make('modals.delete_modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
	<script type="text/javascript">
		function update_banner_status(el) {
			$.post('<?php echo e(route('banners.update_status')); ?>', {
				_token: '<?php echo e(csrf_token()); ?>',
				id: $(el).val(),
				status: $(el).is(':checked') ? 1 : 0
			});
		}
	</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home2/dpdc782/ecomall/resources/views/backend/marketing/banners/index.blade.php ENDPATH**/ ?>
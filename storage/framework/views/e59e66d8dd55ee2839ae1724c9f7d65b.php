<?php if (isset($component)) { $__componentOriginald68f29c80025f50b5cf5860d232d53d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald68f29c80025f50b5cf5860d232d53d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app-sidebar','data' => ['title' => 'PoziFynda — Report a Fault','page' => 'report-fault']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — Report a Fault','page' => 'report-fault']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

  <div class="panel-head">
    <div>
      <h1>Report a Fault</h1>
      <p class="muted">Report maintenance issues for your rental property</p>
    </div>
  </div>

  <section class="card overflow-y-auto invisible-scrollbar" style="max-width: 800px; margin: 0 auto;">
    <form method="POST" action="<?php echo e(route('maintenance.store')); ?>">
      <?php echo csrf_field(); ?>

      <div class="row">
        <label>Select Property</label>
        <select name="listing_id" required>
          <option value="">Choose a property...</option>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
          <option value="<?php echo e($listing->id); ?>"><?php echo e($listing->name); ?> - <?php echo e($listing->address); ?></option>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
      </div>

      <div class="row">
        <label>Category</label>
        <select name="category" required>
          <option value="">Choose a category...</option>
          <option value="plumbing">Plumbing</option>
          <option value="electrical">Electrical</option>
          <option value="structural">Structural</option>
          <option value="appliance">Appliance</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="row">
        <label>Description</label>
        <textarea name="description" rows="5" placeholder="Describe the issue in detail..." required></textarea>
      </div>

      <div style="margin-top: 24px;">
        <button type="submit" class="btn">
          <i class="fa-solid fa-paper-plane"></i> Submit Report
        </button>
      </div>
    </form>
  </section>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listings->count() === 0): ?>
  <div class="alert" style="margin-top: 16px;">
    <i class="fa-solid fa-info-circle"></i>
    You don't have any active bookings yet. <a href="<?php echo e(route('home')); ?>" style="text-decoration: underline;">Browse listings</a> to book a property first.
  </div>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $attributes = $__attributesOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $component = $__componentOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__componentOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?><?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/report-fault.blade.php ENDPATH**/ ?>
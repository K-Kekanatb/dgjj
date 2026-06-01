<?php if (isset($component)) { $__componentOriginald68f29c80025f50b5cf5860d232d53d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald68f29c80025f50b5cf5860d232d53d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app-sidebar','data' => ['title' => 'PoziFynda — My Payments','page' => 'payments']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'PoziFynda — My Payments','page' => 'payments']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

  <div class="panel-head">
    <div>
      <h1>Bookings & Payments</h1>
      <p class="muted">View your payment history and booking status</p>
    </div>
  </div>

  <section class="card overflow-y-auto invisible-scrollbar">
    <div class="card-head">
      <h2>Payment History</h2>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payments->count() > 0): ?>
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <th style="text-align: left; padding: 12px;">Property</th>
            <th style="text-align: left; padding: 12px;">Amount</th>
            <th style="text-align: left; padding: 12px;">Status</th>
            <th style="text-align: left; padding: 12px;">Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <tr style="border-bottom: 1px solid #f3f4f6;">
              <td style="padding: 12px;">
                <div style="font-weight: 500;"><?php echo e($payment->listing->name); ?></div>
                <div class="muted small"><?php echo e($payment->listing->address); ?></div>
              </td>
              <td style="padding: 12px;">R<?php echo e(number_format($payment->amount)); ?></td>
              <td style="padding: 12px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->status === 'held_by_admin'): ?>
                  <span class="badge warn">In Escrow</span>
                <?php elseif($payment->status === 'released_to_owner'): ?>
                  <span class="badge good">Released</span>
                <?php elseif($payment->status === 'refunded'): ?>
                  <span class="badge" style="background: #ef4444;">Refunded</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
              </td>
              <td style="padding: 12px;"><?php echo e($payment->paid_at ? $payment->paid_at->format('M j, Y') : 'N/A'); ?></td>
            </tr>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </tbody>
      </table>

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payments->hasPages()): ?>
        <div style="margin-top: 16px; display: flex; justify-content: center;">
          <?php echo e($payments->links()); ?>

        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php else: ?>
      <div style="padding: 40px; text-align: center;">
        <div class="muted">No payments yet.</div>
        <a href="<?php echo e(route('home')); ?>" class="btn" style="margin-top: 12px; display: inline-block;">Browse Listings</a>
      </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $attributes = $__attributesOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__attributesOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald68f29c80025f50b5cf5860d232d53d1)): ?>
<?php $component = $__componentOriginald68f29c80025f50b5cf5860d232d53d1; ?>
<?php unset($__componentOriginald68f29c80025f50b5cf5860d232d53d1); ?>
<?php endif; ?>
<?php /**PATH C:\dev\Pozi-Fyndar\resources\views/pozifynda/payments.blade.php ENDPATH**/ ?>
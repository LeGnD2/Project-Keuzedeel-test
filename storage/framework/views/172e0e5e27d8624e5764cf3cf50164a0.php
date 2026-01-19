

<?php $__env->startSection('title', $keuzedeel->titel); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Back Button -->
    <a href="<?php echo e(route('keuzedelen.index')); ?>" 
       class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6 group transition">
        <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Terug naar overzicht
    </a>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        
        <!-- Header Image/Gradient -->
        <?php if($keuzedeel->afbeelding): ?>
            <div class="h-80 overflow-hidden">
                <img src="<?php echo e($keuzedeel->afbeelding); ?>" 
                     alt="<?php echo e($keuzedeel->titel); ?>" 
                     class="w-full h-full object-cover">
            </div>
        <?php else: ?>
            <div class="h-80 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 animate-gradient relative overflow-hidden">
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-9xl opacity-20">📚</span>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Content -->
        <div class="p-8 lg:p-12">
            
            <!-- Title & Status -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8">
                <div class="flex-1 mb-4 lg:mb-0">
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-2">
                        <?php echo e($keuzedeel->titel); ?>

                    </h1>
                    <div class="flex items-center space-x-2 text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <span class="text-sm"><?php echo e(implode(', ', $keuzedeel->opleidingen->pluck('naam')->toArray())); ?></span>
                    </div>
                </div>
                
                <!-- Status Badge -->
                <?php if($isIngeschreven): ?>
                    <div class="px-6 py-3 bg-green-100 border-2 border-green-500 text-green-800 rounded-2xl font-bold flex items-center shadow-lg">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Je bent ingeschreven!
                    </div>
                <?php elseif($heeftVoltooide): ?>
                    <div class="px-6 py-3 bg-gray-100 border-2 border-gray-400 text-gray-800 rounded-2xl font-bold flex items-center shadow-lg">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Al afgerond
                    </div>
                <?php elseif($keuzedeel->isVol()): ?>
                    <div class="px-6 py-3 bg-red-100 border-2 border-red-500 text-red-800 rounded-2xl font-bold flex items-center shadow-lg">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        Keuzedeel zit vol
                    </div>
                <?php else: ?>
                    <div class="px-6 py-3 bg-blue-100 border-2 border-blue-500 text-blue-800 rounded-2xl font-bold shadow-lg">
                        Beschikbaar
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Description -->
            <div class="prose max-w-none mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📖 Over dit keuzedeel</h2>
                <div class="text-gray-700 text-lg leading-relaxed whitespace-pre-line">
                    <?php echo e($keuzedeel->beschrijving); ?>

                </div>
            </div>
            
            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                <!-- Periode Card -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border-2 border-blue-200">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-blue-600 font-semibold">Periode</p>
                            <p class="text-lg font-bold text-gray-900"><?php echo e($keuzedeel->periode->naam); ?></p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p>Start: <?php echo e($keuzedeel->periode->start_datum->format('d M Y')); ?></p>
                        <p>Eind: <?php echo e($keuzedeel->periode->eind_datum->format('d M Y')); ?></p>
                    </div>
                </div>
                
                <!-- Docent Card -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 border-2 border-purple-200">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-purple-600 font-semibold">Docent</p>
                            <p class="text-lg font-bold text-gray-900"><?php echo e($keuzedeel->docent ?? 'Nog niet bekend'); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Locatie Card -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 border-2 border-green-200">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-green-600 font-semibold">Locatie</p>
                            <p class="text-lg font-bold text-gray-900"><?php echo e($keuzedeel->locatie ?? 'Nog niet bekend'); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Beschikbare Plekken Card -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6 border-2 border-orange-200">
                    <div class="flex items-center mb-3">
                        <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-orange-600 font-semibold">Beschikbare Plekken</p>
                            <p class="text-lg font-bold text-gray-900"><?php echo e($keuzedeel->beschikbarePlekken()); ?> / <?php echo e($keuzedeel->max_studenten); ?></p>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <div class="w-full bg-white rounded-full h-3 overflow-hidden shadow-inner">
                            <?php
                                $percentage = ($keuzedeel->aantalInschrijvingen() / $keuzedeel->max_studenten) * 100;
                                $color = $percentage >= 90 ? 'bg-red-500' : ($percentage >= 70 ? 'bg-yellow-500' : 'bg-green-500');
                            ?>
                            <div class="<?php echo e($color); ?> h-3 rounded-full transition-all duration-500" 
                                 style="width: <?php echo e(min($percentage, 100)); ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="<?php echo e(route('keuzedelen.index')); ?>" 
                   class="flex-1 px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-2xl hover:bg-gray-50 transition duration-300 text-center shadow-lg">
                    ← Terug naar overzicht
                </a>
                
                <?php if(!$isIngeschreven && !$heeftVoltooide && !$keuzedeel->isVol() && $keuzedeel->periode->isInschrijvingOpen()): ?>
                    <form method="POST" action="<?php echo e(route('inschrijvingen.store', $keuzedeel)); ?>" class="flex-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" 
                                class="w-full px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-2xl hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition duration-300 shadow-2xl hover:shadow-3xl">
                            ✅ Inschrijven voor dit keuzedeel
                        </button>
                    </form>
                <?php elseif(!$keuzedeel->periode->isInschrijvingOpen()): ?>
                    <div class="flex-1 px-8 py-4 bg-gray-200 text-gray-600 font-bold rounded-2xl text-center shadow-lg">
                        Inschrijvingen zijn gesloten
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-Keuzedeel-test\resources\views/keuzedelen/show.blade.php ENDPATH**/ ?>
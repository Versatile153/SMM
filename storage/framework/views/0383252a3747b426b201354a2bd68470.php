<nav class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-2xl safe-area-bottom">
<div class="max-w-mobile mx-auto px-4 py-4 flex justify-between text-sm">

<a href="/home" 
class="flex flex-col items-center gap-1 transition-all duration-200 <?php echo e(request()->is('home') ? 'text-[#f66e14] border-t-2 border-[#f66e14] pt-1 font-semibold' : 'text-gray-500'); ?>">
<i data-lucide="Home" class="w-6 h-6"></i>
Home
</a>

<a href="/orderpage" 
class="flex flex-col items-center gap-1 transition-all duration-200 <?php echo e(request()->is('orderpage') ? 'text-[#f66e14] border-t-2 border-[#f66e14] pt-1 font-semibold' : 'text-gray-500'); ?>">
<i data-lucide="PlusCircle" class="w-6 h-6"></i>
Order
</a>

<a href="/historypage" 
class="flex flex-col items-center gap-1 transition-all duration-200 <?php echo e(request()->is('historypage') ? 'text-[#f66e14] border-t-2 border-[#f66e14] pt-1 font-semibold' : 'text-gray-500'); ?>">
<i data-lucide="ClipboardList" class="w-6 h-6"></i>
History
</a>

<a href="/account" 
class="flex flex-col items-center gap-1 transition-all duration-200 <?php echo e(request()->is('account') ? 'text-[#f66e14] border-t-2 border-[#f66e14] pt-1 font-semibold' : 'text-gray-500'); ?>">
<i data-lucide="UserCircle" class="w-6 h-6"></i>
Account
</a>

</div>
</nav><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/partials/_bottom-nav.blade.php ENDPATH**/ ?>
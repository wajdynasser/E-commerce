@php
    $isEdit = ($mode ?? null) === 'edit';
    $p = $product ?? null;
    $selectedSupplierId = $selectedSupplierId ?? null;
    $preselectedCatIds = $preselectedCatIds ?? [];

    // تجهيز بيانات الفئات للـ data-* بدون تعبيرات معقدة داخل @json
    $catsInitial = [];
    if (!empty($categories)) {
        $catsInitial = $categories->map(function ($parent) {
            return [
                'id'       => (string) $parent->id,
                'name'     => $parent->name,
                'children' => $parent->children->map(function ($child) {
                    return [
                        'id'   => (string) $child->id,
                        'name' => $child->name,
                    ];
                })->values()->all(),
            ];
        })->values()->all();
    }
    $preselectedCats = collect($preselectedCatIds)->map(fn($x)=>(string)$x)->values()->all();
    $startEnabled = (bool) $selectedSupplierId;
@endphp

{{-- المعلومات الأساسية --}}
<div class="mb-8">
    <h4 class="text-md font-medium text-gray-800 mb-4">المعلومات الأساسية</h4>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- الاسم --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">اسم المنتج *</label>
            <input type="text" name="name"
                   value="{{ old('name', $p->name ?? '') }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- العلامة التجارية --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">العلامة التجارية *</label>
            <select name="brand_id" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">اختر علامة تجارية</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}"
                        @selected(old('brand_id', $p->brand_id ?? null) == $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
            @error('brand_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- المورد --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">المورد *</label>
            <select name="supplier_id" id="supplier" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">اختر مورد</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        @selected(old('supplier_id', $selectedSupplierId) == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
            @error('supplier_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- الفئات --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">الفئات <span class="text-red-500">*</span></label>

            <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5"
                 id="categories-ui"
                 data-fetch-url-template="{{ $categoriesUrlTemplate }}"
                 data-initial='@json($catsInitial)'
                 data-preselected='@json($preselectedCats)'
                 data-start-enabled='@json($startEnabled)'>
                <div class="flex items-start justify-between gap-4" dir="rtl">
                    <div class="flex-1">
                        <div class="text-center text-sm text-gray-600 mb-2">الفئة الرئيسية</div>
                        <div class="mx-auto max-w-xs">
                            <select id="parentCategory"
                                    class="w-full rounded-full border border-gray-300 bg-white px-3 py-2 text-gray-800 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">— اختر فئة رئيسية —</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex-1">
                        <div class="text-center text-sm text-gray-600 mb-2">الفئات الفرعية المرتبطة</div>
                        <div class="mx-auto max-w-xs">
                            <select id="childCategory"
                                    class="w-full rounded-full border border-gray-300 bg-white px-3 py-2 text-gray-800 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">— اختر فئة فرعية —</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex-1">
                        <div class="text-right text-sm text-gray-600 mb-2">الفئات المختارة</div>
                        <div class="flex flex-wrap gap-2 justify-end" id="chosenChips"></div>
                        <div id="chosenInputs"></div>
                    </div>
                </div>
            </div>

            @error('categories') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- الأسعار --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">سعر التكلفة *</label>
            <input type="number" step="0.01" min="0" name="cost_price"
                   value="{{ old('cost_price', $p->cost_price ?? '') }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('cost_price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">سعر البيع *</label>
            <input type="number" step="0.01" min="0" name="selling_price"
                   value="{{ old('selling_price', $p->selling_price ?? '') }}" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @error('selling_price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- القماش/العناية --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">نوع القماش</label>
            @php
                $fabricVal = old('fabric_type', $p->fabric_type ?? '');
                $fabricOpts = ['' => '—', 'cotton'=>'قطن','polyester'=>'بوليستر','silk'=>'حرير','wool'=>'صوف','denim'=>'دينيم'];
            @endphp
            <select name="fabric_type"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($fabricOpts as $k=>$lbl)
                    <option value="{{ $k }}" @selected($fabricVal === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            @error('fabric_type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">تعليمات العناية</label>
            @php
                $careVal = old('care_instructions', $p->care_instructions ?? '');
                $careOpts = ['' => '—', 'machine_wash'=>'غسيل آلي','hand_wash'=>'غسيل يدوي','dry_clean'=>'تنظيف جاف'];
            @endphp
            <select name="care_instructions"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($careOpts as $k=>$lbl)
                    <option value="{{ $k }}" @selected($careVal === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            @error('care_instructions') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- الوصف --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">الوصف</label>
            <textarea name="description" rows="3"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $p->description ?? '') }}</textarea>
            @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- الحالة --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">الحالة</label>
            <div class="mt-2">
                <label class="inline-flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                           @checked(old('is_active', $p->is_active ?? 1))>
                    <span class="mr-2">منتج نشط</span>
                </label>
            </div>
            @error('is_active') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

{{-- المقاسات --}}
@php
    $computedSizeType = old('size_type', $p->size_type ?? '');
    $existingBasicSizeId = old('basic_size_id', $p->basic_size_id ?? null);
@endphp
<div class="mb-8">
    <h4 class="text-md font-medium text-gray-800 mb-4">المتغيرات (الألوان والمقاسات)</h4>
    <div class="mb-6">
        <h5 class="text-sm font-medium text-gray-700 mb-2">المقاسات</h5>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700">نوع المقاس *</label>
                <select name="size_type" id="size_type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="">اختر نوع المقاس</option>
                    <option value="basic"        @selected($computedSizeType === 'basic')>أساسي</option>
                    <option value="length_width" @selected($computedSizeType === 'length_width')>طول × عرض</option>
                    <option value="numeric"      @selected($computedSizeType === 'numeric')>رقمي</option>
                </select>
                @error('size_type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="basicSizesContainer" class="{{ $computedSizeType === 'basic' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-gray-700">المقاس الأساسي</label>
                <select name="basic_size_id" id="basic_size_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">اختر المقاس</option>
                    @foreach ($sizes as $sz)
                        <option value="{{ $sz->id }}" @selected($existingBasicSizeId == $sz->id)>
                            {{ $sz->name }} ({{ $sz->type }})
                        </option>
                    @endforeach
                </select>
                @error('basic_size_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="lengthWidthContainer" class="{{ $computedSizeType === 'length_width' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-gray-700">الأبعاد (طول × عرض)</label>
                <div class="mt-1 grid grid-cols-2 gap-3">
                    <input type="number" step="0.01" name="length" value="{{ old('length', $p->length ?? '') }}" placeholder="الطول"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <input type="number" step="0.01" name="width" value="{{ old('width', $p->width ?? '') }}" placeholder="العرض"
                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                @error('length') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                @error('width')  <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="numericSizeContainer" class="{{ $computedSizeType === 'numeric' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-gray-700">المقاس الرقمي</label>
                <input type="number" step="0.01" name="numeric_size" value="{{ old('numeric_size', $p->numeric_size ?? '') }}" placeholder="مثال: 42"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('numeric_size') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- متغيرات جديدة --}}
    @php $oldVariants = old('variants'); @endphp
    <div id="variants-container" data-next-index="{{ $oldVariants ? count($oldVariants) : ($isEdit ? 0 : 1) }}">
        @if ($oldVariants)
            @foreach ($oldVariants as $i => $var)
                @include('admin.products._variant_row', ['i' => $i, 'var' => $var, 'colors' => $colors])
            @endforeach
        @elseif(!$isEdit)
            @include('admin.products._variant_row', ['i' => 0, 'var' => null, 'colors' => $colors])
        @endif
    </div>
    <button type="button" id="add-variant"
            class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-300">
        <i class="fas fa-plus mr-2"></i> إضافة متغير جديد
    </button>
    @error('variants') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
</div>

{{-- صور جديدة --}}
@php $oldImages = old('images'); @endphp
<div class="mb-8">
    <h4 class="text-md font-medium text-gray-800 mb-4">صور المنتج</h4>

    <div id="images-container"
         data-next-index="{{ $oldImages ? count($oldImages) : ($isEdit ? 0 : 1) }}">
        @if ($oldImages)
            @foreach ($oldImages as $i => $img)
                @include('admin.products._image_row', ['i' => $i, 'img' => $img, 'colors' => $colors])
            @endforeach
        @elseif(!$isEdit)
            @include('admin.products._image_row', ['i' => 0, 'img' => null, 'colors' => $colors])
        @endif
    </div>

    <button type="button" id="add-image"
            class="mt-2 inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-md font-semibold text-xs text-gray-700 hover:bg-gray-300">
        <i class="fas fa-plus mr-2"></i> إضافة صورة أخرى
    </button>
    @error('images') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
</div>

{{-- تمبلتس للإضافة الديناميكية --}}
<template id="image-template">
    @include('admin.products._image_row', ['i' => '__INDEX__', 'img' => null, 'colors' => $colors])
</template>

<template id="variant-template">
    @include('admin.products._variant_row', ['i' => '__INDEX__', 'var' => null, 'colors' => $colors])
</template>

@once
    @push('scripts')
        <script>
            // Helpers
            const qs  = (s, c=document)=>c.querySelector(s);
            const qsa = (s, c=document)=>Array.from(c.querySelectorAll(s));

            // Categories UI
            (function() {
                const box = qs('#categories-ui'); if (!box) return;
                const supplierSel = qs('#supplier');
                const parentSel = qs('#parentCategory');
                const childSel  = qs('#childCategory');
                const chipsWrap = qs('#chosenChips');
                const inputsWrap= qs('#chosenInputs');

                const URL_TPL   = box.dataset.fetchUrlTemplate;
                let DATA        = JSON.parse(box.dataset.initial || '[]');
                let PRESELECTED = new Set(JSON.parse(box.dataset.preselected || '[]'));
                let byId = {};

                function mapById(data){
                    const m={};
                    data.forEach(p=>{
                        m[String(p.id)] = {id:String(p.id), name:p.name, parent_id:null};
                        (p.children||[]).forEach(c=>{
                            m[String(c.id)] = {id:String(c.id), name:c.name, parent_id:String(p.id)}
                        });
                    });
                    return m;
                }
                function renderParents(){
                    parentSel.innerHTML = '<option value="">— اختر فئة رئيسية —</option>';
                    (DATA||[]).forEach(p => parentSel.add(new Option(p.name, p.id)));
                    childSel.innerHTML = '<option value="">— اختر فئة فرعية —</option>';
                }
                function renderChildren(pid){
                    childSel.innerHTML = '<option value="">— اختر فئة فرعية —</option>';
                    const parent = (DATA||[]).find(p => String(p.id) === String(pid));
                    if (!parent) return;
                    (parent.children||[]).forEach(c=> childSel.add(new Option(c.name, c.id)));
                }
                function addChip(id){
                    id = String(id);
                    const item = byId[id];
                    if (!item || !item.parent_id) return;
                    if (inputsWrap.querySelector(`[data-id="${id}"]`)) return;

                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center rounded-full bg-gray-200 px-2.5 py-1 text-xs text-gray-700';
                    chip.dataset.id = id;
                    chip.innerHTML = `<button type="button" class="ml-1 text-gray-500 hover:text-red-600" aria-label="remove">&times;</button><span>${item.name}</span>`;
                    chip.querySelector('button').addEventListener('click', () => {
                        chip.remove();
                        inputsWrap.querySelectorAll(`[data-id="${id}"]`).forEach(e=>e.remove());
                        PRESELECTED.delete(id);
                    });
                    chipsWrap.appendChild(chip);

                    const input = document.createElement('input');
                    input.type='hidden'; input.name='categories[]'; input.value=id; input.dataset.id=id;
                    inputsWrap.appendChild(input);

                    PRESELECTED.add(id);
                }
                parentSel.addEventListener('change', e => { renderChildren(e.target.value); childSel.value = ''; });
                childSel.addEventListener('change', e => { const id=e.target.value; if (!id) return; addChip(id); childSel.value=''; });

                function resetUI(){
                    parentSel.disabled = childSel.disabled = true;
                    chipsWrap.innerHTML = ''; inputsWrap.innerHTML = '';
                    parentSel.innerHTML = '<option value="">— اختر فئة رئيسية —</option>';
                    childSel.innerHTML  = '<option value="">— اختر فئة فرعية —</option>';
                }
                function enableUI(){ parentSel.disabled = childSel.disabled = false; }

                async function fetchForSupplier(id){
                    if (!id) { resetUI(); return; }
                    try{
                        const url = URL_TPL.replace('__ID__', id);
                        const res = await fetch(url);
                        const parents = await res.json();
                        DATA = parents.map(p => ({
                            id: String(p.id), name: p.name,
                            children: (p.children || []).map(c => ({id:String(c.id), name:c.name}))
                        }));
                        byId = mapById(DATA);
                        enableUI(); renderParents();

                        const ids = Array.from(PRESELECTED);
                        PRESELECTED = new Set();
                        ids.forEach(x => addChip(x));
                    }catch(e){ console.error(e); resetUI(); }
                }

                if (DATA.length){
                    byId = mapById(DATA);
                    enableUI(); renderParents();
                    Array.from(PRESELECTED).forEach(id => addChip(id));
                } else {
                    resetUI();
                }

                if (box.dataset.startEnabled === 'true' && supplierSel?.value && !DATA.length){
                    fetchForSupplier(supplierSel.value);
                }

                supplierSel?.addEventListener('change', e => fetchForSupplier(e.target.value));
            })();

            // Sizes toggle
            (function(){
                const sizeType = qs('#size_type');
                const basicBox = qs('#basicSizesContainer');
                const lwBox    = qs('#lengthWidthContainer');
                const numBox   = qs('#numericSizeContainer');
                function show(el, on){ el?.classList.toggle('hidden', !on); }
                function update(){
                    const v = sizeType?.value || '';
                    show(basicBox, v==='basic');
                    show(lwBox,   v==='length_width');
                    show(numBox,  v==='numeric');
                }
                sizeType?.addEventListener('change', update); update();
            })();

            // Dynamic rows (images & variants)
            (function(){
                function addFromTemplate(container, tplId){
                    const root = qs('#'+tplId).content.firstElementChild.cloneNode(true);
                    const next = parseInt(container.dataset.nextIndex || '0', 10);
                    qsa('[name]', root).forEach(el => {
                        el.name = el.name.replace('[__INDEX__]', '['+next+']');
                    });
                    container.appendChild(root);
                    container.dataset.nextIndex = String(next + 1);
                }

                // Images
                const imgContainer = qs('#images-container');
                const addImgBtn = qs('#add-image');
                addImgBtn?.addEventListener('click', () => addFromTemplate(imgContainer, 'image-template'));

                imgContainer?.addEventListener('click', (e) => {
                    if (e.target.closest('.remove-image')) {
                        e.target.closest('.image-entry')?.remove();
                    }
                });
                imgContainer?.addEventListener('change', (e) => {
                    const cb = e.target.closest('.main-image');
                    if (!cb) return;
                    if (cb.checked){
                        qsa('.main-image', imgContainer).forEach(other => {
                            if (other !== cb){
                                other.checked = false;
                                const w = other.closest('.image-entry')?.querySelector('.main-price-wrap');
                                if (w) w.classList.add('hidden');
                            }
                        });
                    }
                    const wrap = cb.closest('.image-entry')?.querySelector('.main-price-wrap');
                    if (wrap) wrap.classList.toggle('hidden', !cb.checked);
                });

                // Variants
                const varContainer = qs('#variants-container');
                const addVarBtn = qs('#add-variant');
                addVarBtn?.addEventListener('click', () => addFromTemplate(varContainer, 'variant-template'));
                varContainer?.addEventListener('click', (e) => {
                    if (e.target.closest('.remove-variant')) {
                        e.target.closest('.variant-entry')?.remove();
                    }
                });
            })();
        </script>
    @endpush
@endonce

@extends('layouts.app')

@section('title', 'Style Guide')

@section('content')
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,600|inter:400,600" rel="stylesheet" />
<section class="py-5">
    <div class="container">
        <h3 class="mb-4" style="font-family: 'Instrument Sans', system-ui;">Style Guide Aplikasi</h3>
        <div class="mb-5">
            <h5 class="mb-3" style="font-family: 'Instrument Sans', system-ui;">Color Palette</h5>
            <div class="d-flex flex-wrap gap-3">
                <div class="p-3 text-center" style="width:140px;background:#7C3AED;color:#fff;border-radius:8px;">
                    <div>Primary</div>
                    <small>#7C3AED</small>
                </div>
                <div class="p-3 text-center" style="width:140px;background:#06B6D4;color:#fff;border-radius:8px;">
                    <div>Secondary</div>
                    <small>#06B6D4</small>
                </div>
                <div class="p-3 text-center" style="width:140px;background:#F59E0B;color:#0F172A;border-radius:8px;">
                    <div>Accent</div>
                    <small>#F59E0B</small>
                </div>
                <div class="p-3 text-center" style="width:140px;background:#F8FAFC;color:#0F172A;border-radius:8px;border:1px solid #CBD5E1;">
                    <div>Neutral-100</div>
                    <small>#F8FAFC</small>
                </div>
                <div class="p-3 text-center" style="width:140px;background:#CBD5E1;color:#0F172A;border-radius:8px;">
                    <div>Neutral-300</div>
                    <small>#CBD5E1</small>
                </div>
                <div class="p-3 text-center" style="width:140px;background:#0F172A;color:#fff;border-radius:8px;">
                    <div>Neutral-900</div>
                    <small>#0F172A</small>
                </div>
            </div>
        </div>
        <div class="mb-5">
            <h5 class="mb-3" style="font-family: 'Instrument Sans', system-ui;">Typography</h5>
            <div class="mb-2" style="font-family: 'Instrument Sans', system-ui; font-weight:600; font-size:32px; line-height:40px;">Heading 1</div>
            <div class="mb-2" style="font-family: 'Instrument Sans', system-ui; font-weight:600; font-size:24px; line-height:32px;">Heading 2</div>
            <div class="mb-3" style="font-family: 'Instrument Sans', system-ui; font-weight:600; font-size:20px; line-height:28px;">Heading 3</div>
            <p class="mb-1" style="font-family: 'Inter', system-ui; font-size:16px; line-height:24px;">Body text contoh dengan ukuran 16px dan line-height 24px.</p>
            <p class="text-muted" style="font-family: 'Inter', system-ui; font-size:12px; line-height:16px;">Caption kecil 12px untuk keterangan tambahan.</p>
        </div>
        <div class="mb-5">
            <h5 class="mb-3" style="font-family: 'Instrument Sans', system-ui;">Spacing Scale (8px grid)</h5>
            <div class="d-flex align-items-end gap-3">
                <div class="bg-light border" style="width:60px;height:8px;"></div>
                <div class="bg-light border" style="width:60px;height:16px;"></div>
                <div class="bg-light border" style="width:60px;height:24px;"></div>
                <div class="bg-light border" style="width:60px;height:32px;"></div>
                <div class="bg-light border" style="width:60px;height:40px;"></div>
                <div class="bg-light border" style="width:60px;height:48px;"></div>
            </div>
            <div class="d-flex gap-3 mt-2">
                <small>8</small><small>16</small><small>24</small><small>32</small><small>40</small><small>48</small>
            </div>
        </div>
        <div class="mb-4">
            <h5 class="mb-3" style="font-family: 'Instrument Sans', system-ui;">Components</h5>
            <div class="mb-4">
                <div class="mb-2">Buttons</div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-primary">Primary</button>
                    <button class="btn btn-secondary">Secondary</button>
                    <button class="btn btn-outline-primary">Outline Primary</button>
                    <button class="btn btn-warning">Accent</button>
                </div>
            </div>
            <div class="mb-4">
                <div class="mb-2">Cards</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card food-card">
                            <div class="card-body">
                                <h6 class="card-title" style="font-family: 'Instrument Sans', system-ui;">Card Title</h6>
                                <p class="card-text" style="font-family: 'Inter', system-ui;">Contoh card dengan teks dan tombol.</p>
                                <button class="btn btn-primary btn-sm">Aksi</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card food-card">
                            <div class="card-body">
                                <h6 class="card-title" style="font-family: 'Instrument Sans', system-ui;">Card Title</h6>
                                <p class="card-text" style="font-family: 'Inter', system-ui;">Variasi tanpa tombol.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="mb-2">Input Fields</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Text</label>
                        <input type="text" class="form-control" placeholder="Masukkan teks">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="nama@email.com">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Select</label>
                        <select class="form-select">
                            <option>Pilihan 1</option>
                            <option>Pilihan 2</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" id="check1">
                            <label class="form-check-label" for="check1">Checkbox</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        
        <hr class="my-5">

        <h3 class="mb-4" style="font-family: 'Instrument Sans', system-ui;">2. Wireframe Low-Fidelity (Halaman Utama)</h3>
        <p class="mb-4 text-muted">Wireframe ini dirancang dengan memperhatikan Fitts's Law (ukuran CTA), Visual Hierarchy (Produk Unggulan), dan Z-Pattern Scanning.</p>

        <div class="border rounded-3 p-4 bg-white shadow-sm" style="max-width: 1000px; margin: 0 auto;">
            <!-- Wireframe Container -->
            <div class="d-flex flex-column gap-4">
                
                <!-- Navbar (Scanning Start) -->
                <div class="d-flex justify-content-between align-items-center p-3 border border-dashed bg-light">
                    <div class="bg-secondary opacity-50 rounded" style="width: 120px; height: 40px;"></div> <!-- Logo -->
                    <div class="d-flex gap-3">
                        <div class="bg-secondary opacity-25 rounded" style="width: 80px; height: 20px;"></div>
                        <div class="bg-secondary opacity-25 rounded" style="width: 80px; height: 20px;"></div>
                        <div class="bg-secondary opacity-25 rounded" style="width: 80px; height: 20px;"></div>
                    </div>
                </div>

                <!-- Hero Section (Z-Pattern Diagonal & Fitts's Law) -->
                <div class="row align-items-center py-5 px-4 border border-dashed mx-0 bg-light">
                    <div class="col-md-6">
                        <!-- Headline -->
                        <div class="bg-dark opacity-75 rounded mb-3" style="width: 80%; height: 48px;"></div>
                        <div class="bg-dark opacity-75 rounded mb-4" style="width: 60%; height: 48px;"></div>
                        
                        <!-- Subhead -->
                        <div class="bg-secondary opacity-25 rounded mb-2" style="width: 90%; height: 16px;"></div>
                        <div class="bg-secondary opacity-25 rounded mb-5" style="width: 70%; height: 16px;"></div>
                        
                        <!-- CTA Button (Fitts's Law: Large & Prominent) -->
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-dark rounded text-white d-flex align-items-center justify-content-center" style="width: 200px; height: 60px; font-weight: bold;">CTA BUTTON</div>
                            <small class="text-danger fst-italic">← Fitts's Law: Target Besar & Mudah Dijangkau</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!-- Hero Image -->
                        <div class="bg-secondary opacity-25 rounded w-100 animate-float" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                             <i class="fas fa-image fa-3x text-muted"></i>
                             <span class="ms-2 text-muted">Moving Image Placeholder</span>
                        </div>
                    </div>
                </div>

                <!-- Featured Products (Visual Hierarchy) -->
                <div class="py-4 px-4 border border-dashed bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="bg-dark opacity-50 rounded" style="width: 200px; height: 32px;"></div> <!-- Section Title -->
                        <small class="text-danger fst-italic">Visual Hierarchy: Produk Unggulan Menonjol</small>
                    </div>
                    
                    <div class="row g-4">
                        <!-- Product Card 1 -->
                        <div class="col-md-4">
                            <div class="border p-3 bg-white h-100">
                                <div class="bg-secondary opacity-25 rounded w-100 mb-3" style="height: 150px;"></div>
                                <div class="bg-dark opacity-50 rounded mb-2" style="width: 70%; height: 24px;"></div>
                                <div class="bg-secondary opacity-25 rounded mb-3" style="width: 40%; height: 16px;"></div>
                                <div class="bg-dark opacity-75 rounded w-100" style="height: 40px;"></div>
                            </div>
                        </div>
                        <!-- Product Card 2 -->
                        <div class="col-md-4">
                            <div class="border p-3 bg-white h-100">
                                <div class="bg-secondary opacity-25 rounded w-100 mb-3" style="height: 150px;"></div>
                                <div class="bg-dark opacity-50 rounded mb-2" style="width: 70%; height: 24px;"></div>
                                <div class="bg-secondary opacity-25 rounded mb-3" style="width: 40%; height: 16px;"></div>
                                <div class="bg-dark opacity-75 rounded w-100" style="height: 40px;"></div>
                            </div>
                        </div>
                        <!-- Product Card 3 -->
                        <div class="col-md-4">
                            <div class="border p-3 bg-white h-100">
                                <div class="bg-secondary opacity-25 rounded w-100 mb-3" style="height: 150px;"></div>
                                <div class="bg-dark opacity-50 rounded mb-2" style="width: 70%; height: 24px;"></div>
                                <div class="bg-secondary opacity-25 rounded mb-3" style="width: 40%; height: 16px;"></div>
                                <div class="bg-dark opacity-75 rounded w-100" style="height: 40px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="p-4 border border-dashed bg-secondary opacity-10 mt-auto">
                    <div class="row">
                        <div class="col-md-4"><div class="bg-secondary opacity-25 rounded mb-2" style="width: 50%; height: 20px;"></div></div>
                        <div class="col-md-4"><div class="bg-secondary opacity-25 rounded mb-2" style="width: 50%; height: 20px;"></div></div>
                        <div class="col-md-4"><div class="bg-secondary opacity-25 rounded mb-2" style="width: 50%; height: 20px;"></div></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

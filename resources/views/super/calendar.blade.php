@extends('layouts.super-main')
@section('title', $title)

@section('super_content')
<div class="bs-stack-4 pb-3">

    <!-- 1. Header & Navigation Toolbar -->
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between gap-3 bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <div class="w-12 h-12 rounded-3 bg-gradient-indigo d-flex align-items-center justify-content-center text-white shadow shadow-indigo-100 flex-shrink-0">
                <i class="fa-solid fa-calendar-days fs-4"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="fs-3 fw-bold text-body">Kalender & Penjadwalan Depo</h1>
                    <span class="d-inline-flex align-items-center px-2 py-1 rounded-pill fs-xs fw-semibold surface-soft-indigo text-indigo border border-primary-subtle">
                        <i class="fa-solid fa-circle fs-2xs me-2 animate-pulse text-indigo"></i> {{ $currentMonthName }} {{ $year }}
                    </span>
                </div>
                <p class="fs-sm text-body-secondary mt-1">Pantau jadwal kapal, pergerakan gate-in/out, maintenance kontainer, dan agenda operasional depo secara real-time.</p>
            </div>
        </div>

        <!-- Filter & Action Controls -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Filter Kategori Event -->
            <form method="GET" action="{{ route('super.calendar') }}" id="filterForm" class="d-flex flex-wrap align-items-center gap-2">
                <input type="hidden" name="year" value="{{ $year }}">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="view" id="activeViewInput" value="{{ $selectedView }}">

                <div class="position-relative">
                    <select name="category" onchange="document.getElementById('filterForm').submit()" class="appearance-none bg-body-tertiary border border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer">
                        <option value="all" {{ $selectedCategory == 'all' ? 'selected' : '' }}>📌 Semua Kategori</option>
                        <option value="vessel" {{ $selectedCategory == 'vessel' ? 'selected' : '' }}>🚢 Jadwal Kapal (Vessel)</option>
                        <option value="receiving" {{ $selectedCategory == 'receiving' ? 'selected' : '' }}>📥 Gate-In (Receiving)</option>
                        <option value="delivery" {{ $selectedCategory == 'delivery' ? 'selected' : '' }}>📤 Gate-Out (Delivery)</option>
                        <option value="maintenance" {{ $selectedCategory == 'maintenance' ? 'selected' : '' }}>🔧 Maintenance & PTI</option>
                        <option value="operational" {{ $selectedCategory == 'operational' ? 'selected' : '' }}>📋 Operasional & Rapat</option>
                    </select>
                    <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                        <i class="fa-solid fa-chevron-down fs-xs"></i>
                    </div>
                </div>

                <div class="position-relative">
                    <select name="customer" onchange="document.getElementById('filterForm').submit()" class="appearance-none bg-body-tertiary border border-secondary-subtle text-body-secondary fs-xs fw-medium rounded-3 ps-3 pe-3 py-2 cursor-pointer max-w-[180px] text-truncate">
                        <option value="all" {{ $selectedCustomer == 'all' ? 'selected' : '' }}>🏢 Semua Pelanggan</option>
                        @foreach($customersList as $cName)
                            <option value="{{ $cName }}" {{ $selectedCustomer == $cName ? 'selected' : '' }}>{{ $cName }}</option>
                        @endforeach
                    </select>
                    <div class="pe-none position-absolute inset-y-0 end-0 d-flex align-items-center px-2 text-body-secondary">
                        <i class="fa-solid fa-chevron-down fs-xs"></i>
                    </div>
                </div>
            </form>

            <!-- Export CSV -->
            <button type="button" data-href="{{ route('super.calendar_export') }}" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-medium text-success surface-soft-emerald border border-success-subtle rounded-3 shadow-sm cursor-pointer" title="Export Jadwal ke CSV">
                <i class="fa-solid fa-file-csv text-success"></i>
                <span class="d-none d-sm-inline">Export CSV</span>
            </button>

            <!-- Tombol Tambah Jadwal Baru -->
            <button type="button" onclick="openAddEventModal()" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200 cursor-pointer">
                <i class="fa-solid fa-plus fs-xs"></i>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    </div>

    <!-- 2. Ringkasan Metrik Jadwal Bulan Ini -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-md-cols-3 bs-lg-cols-5 gap-3 gap-sm-3">
        <!-- Metric 1: Total Event -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Total Agenda</span>
                <span class="w-8 h-8 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-calendar-check"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-body">{{ $totalEventsCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Jadwal</span>
            </div>
            <div class="mt-1 fs-2xs text-indigo fw-medium text-truncate">
                Bulan {{ $currentMonthName }} {{ $year }}
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-indigo"></div>
        </div>

        <!-- Metric 2: Jadwal Kapal -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Jadwal Kapal</span>
                <span class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-ship"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-primary">{{ $vesselCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Vessel</span>
            </div>
            <div class="mt-1 fs-2xs text-primary fw-medium text-truncate">
                ETA / ETD Dermaga
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-primary text-white"></div>
        </div>

        <!-- Metric 3: Gate In (Receiving) -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Gate In Booking</span>
                <span class="w-8 h-8 rounded-3 surface-soft-cyan text-primary d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-primary">{{ $receivingCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Batch</span>
            </div>
            <div class="mt-1 fs-2xs text-primary fw-medium text-truncate">
                Penerimaan Kontainer
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-primary text-white"></div>
        </div>

        <!-- Metric 4: Gate Out (Delivery) -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Gate Out Booking</span>
                <span class="w-8 h-8 rounded-3 surface-soft-emerald text-success d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-truck-arrow-right"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-success">{{ $deliveryCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Batch</span>
            </div>
            <div class="mt-1 fs-2xs text-success fw-medium text-truncate">
                Pengeluaran Kontainer
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-success text-white"></div>
        </div>

        <!-- Metric 5: Maintenance & PTI -->
        <div class="bg-body rounded-4 p-3 border border-secondary-subtle shadow-sm position-relative overflow-hidden group bs-col-span-2 bs-sm-col-span-1">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fs-2xs fw-bold text-uppercase text-body-secondary">Survey & PTI</span>
                <span class="w-8 h-8 rounded-3 surface-soft-amber text-warning d-flex align-items-center justify-content-center fs-xs fw-bold">
                    <i class="fa-solid fa-wrench"></i>
                </span>
            </div>
            <div class="mt-2">
                <span class="fs-3 fw-bold text-warning">{{ $maintenanceCount }}</span>
                <span class="fs-xs fw-medium text-body-secondary ms-1">Inspeksi</span>
            </div>
            <div class="mt-1 fs-2xs text-warning fw-medium text-truncate">
                Reefer & Repair Box
            </div>
            <div class="position-absolute bottom-0 start-0 end-0 h-1 btn-amber"></div>
        </div>
    </div>

    <!-- 3. Calendar Navigator & View Switcher Bar -->
    <div class="bg-body p-3 rounded-4 border border-secondary-subtle shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
        <!-- Month Navigation (Prev, Current, Next, Today) -->
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.calendar', ['year' => $prevMonthYear, 'month' => $prevMonthNum, 'category' => $selectedCategory, 'customer' => $selectedCustomer, 'view' => $selectedView]) }}" class="d-inline-flex align-items-center justify-content-center h-10 w-10 rounded-3 border border-secondary-subtle bg-body text-body-secondary shadow-sm" title="Bulan Sebelumnya">
                <i class="fa-solid fa-chevron-left fs-xs"></i>
            </a>

            <div class="d-flex align-items-center gap-2 px-2">
                <span class="fs-4 fw-bold text-body min-w-[170px] text-center">
                    {{ $currentMonthName }} {{ $year }}
                </span>
            </div>

            <a href="{{ route('super.calendar', ['year' => $nextMonthYear, 'month' => $nextMonthNum, 'category' => $selectedCategory, 'customer' => $selectedCustomer, 'view' => $selectedView]) }}" class="d-inline-flex align-items-center justify-content-center h-10 w-10 rounded-3 border border-secondary-subtle bg-body text-body-secondary shadow-sm" title="Bulan Berikutnya">
                <i class="fa-solid fa-chevron-right fs-xs"></i>
            </a>

            <button type="button" data-href="{{ route('super.calendar', ['year' => date('Y'), 'month' => date('n'), 'category' => $selectedCategory, 'customer' => $selectedCustomer, 'view' => $selectedView]) }}" class="ms-2 d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 border border-secondary-subtle bg-body-tertiary text-body-secondary shadow-sm">
                <i class="fa-solid fa-rotate-left fs-2xs"></i>
                <span>Hari Ini</span>
            </button>
        </div>

        <!-- View Switcher Tabs (Bulan, Minggu, Hari, Agenda List) -->
        <div class="d-flex align-items-center p-1 bg-body-tertiary rounded-3 align-self-start self-auto">
            <button type="button" onclick="switchView('month')" class="view-tab-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $selectedView == 'month' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" id="tab-month">
                <i class="fa-solid fa-table-cells me-2"></i> Bulan
            </button>
            <button type="button" onclick="switchView('week')" class="view-tab-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $selectedView == 'week' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" id="tab-week">
                <i class="fa-solid fa-calendar-week me-2"></i> Minggu
            </button>
            <button type="button" onclick="switchView('day')" class="view-tab-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $selectedView == 'day' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" id="tab-day">
                <i class="fa-solid fa-calendar-day me-2"></i> Hari
            </button>
            <button type="button" onclick="switchView('list')" class="view-tab-btn px-3 py-2 rounded-3 fs-xs fw-semibold {{ $selectedView == 'list' ? 'bg-body text-indigo shadow-sm' : 'text-body-secondary' }}" id="tab-list">
                <i class="fa-solid fa-list-ul me-2"></i> Agenda
            </button>
        </div>
    </div>

    <!-- 4. Main Grid: Calendar Container & Side Widget -->
    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-xl-cols-4 gap-3">

        <!-- Left / Center: Interactive Calendar Board (3 Columns on XL) -->
        <div class="bs-xl-col-span-3 bs-stack-4">

            <!-- A. MONTH VIEW CONTAINER -->
            <div id="view-month-container" class="calendar-view {{ $selectedView == 'month' ? 'd-block' : 'd-none' }} bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                
                <!-- Day Names Header (Senin - Minggu) -->
                <div class="d-grid bs-cols-7 border-bottom border-secondary-subtle bg-body-tertiary text-center fs-xs fw-bold text-body-secondary py-3">
                    <div class="text-body-secondary">SENIN</div>
                    <div class="text-body-secondary">SELASA</div>
                    <div class="text-body-secondary">RABU</div>
                    <div class="text-body-secondary">KAMIS</div>
                    <div class="text-body-secondary">JUMAT</div>
                    <div class="text-indigo">SABTU</div>
                    <div class="text-danger">MINGGU</div>
                </div>

                <!-- Calendar Days 7x5/6 Grid -->
                <div class="d-grid bs-cols-7 auto-rows-fr bs-divide-x bs-divide-y border-bottom border-secondary-subtle">
                    
                    {{-- 1. Trailing Days from Previous Month --}}
                    @for ($i = 0; $i < $startOffset; $i++)
                        @php
                            $prevDayNum = $prevMonthDays - $startOffset + $i + 1;
                            $prevDateStr = sprintf('%04d-%02d-%02d', $prevMonthYear, $prevMonthNum, $prevDayNum);
                        @endphp
                        <div class="min-h-[110px] min-h-[130px] p-2 p-sm-2 bg-body-tertiary text-light opacity-60 user-select-none">
                            <div class="text-end fs-xs fw-medium text-body-secondary mb-1">
                                {{ $prevDayNum }}
                            </div>
                        </div>
                    @endfor

                    {{-- 2. Current Month Days --}}
                    @for ($day = 1; $day <= $totalDaysInMonth; $day++)
                        @php
                            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                            $isToday = ($dateStr === $todayStr);
                            $dayOfWeek = date('N', strtotime($dateStr)); // 1 (Mon) to 7 (Sun)
                            $isWeekend = ($dayOfWeek == 6 || $dayOfWeek == 7);
                            $dayEvents = $eventsByDate[$dateStr] ?? [];
                        @endphp

                        <div class="min-h-[110px] min-h-[135px] p-2 p-sm-2 group position-relative d-flex flex-column justify-content-between {{ $isToday ? 'surface-soft-indigo' : ($isWeekend ? 'bg-body-tertiary' : 'bg-body') }}"
                             onclick="handleCellClick(event, '{{ $dateStr }}')">
                            
                            <!-- Day Header (Date Number & Add Button) -->
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <button type="button" onclick="event.stopPropagation(); openAddEventModalWithDate('{{ $dateStr }}')" class="opacity-0 text-body-secondary p-1 rounded-2 fs-2xs" title="Tambah jadwal tanggal {{ $day }}">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                
                                <div class="d-flex align-items-center gap-1">
                                    @if($isToday)
                                        <span class="d-none d-sm-inline-block fs-2xs fw-bold text-uppercase px-2 py-1 rounded-2 btn-indigo text-white">
                                            HARI INI
                                        </span>
                                    @endif
                                    <span class="d-inline-flex align-items-center justify-content-center h-6 w-6 rounded-pill fs-xs fw-bold {{ $isToday ? 'btn-indigo text-white shadow-sm' : ($dayOfWeek == 7 ? 'text-danger fw-bold' : ($dayOfWeek == 6 ? 'text-indigo fw-bold' : 'text-body')) }}">
                                        {{ $day }}
                                    </span>
                                </div>
                            </div>

                            <!-- Event Badges List in Cell -->
                            <div class="bs-stack-1 overflow-y-auto max-h-[85px] custom-scrollbar flex-grow-1 pe-1">
                                @forelse($dayEvents as $evt)
                                    @php
                                        $badgeBg = match($evt['category'] ?? '') {
                                            'vessel' => 'border surface-soft-indigo text-indigo border-primary-subtle',
                                            'receiving' => 'border surface-soft-cyan text-primary border-info-subtle',
                                            'delivery' => 'border surface-soft-emerald text-success border-success-subtle',
                                            'maintenance' => 'border surface-soft-amber text-warning border-warning-subtle',
                                            default => 'border surface-soft-indigo text-indigo border-primary-subtle',
                                        };
                                        $icon = $evt['icon'] ?? 'fa-calendar';
                                    @endphp
                                    <div onclick="event.stopPropagation(); showEventDetail({{ json_encode($evt) }})"
                                         class="px-2 py-1 rounded-2 fs-2xs fw-medium border {{ $badgeBg }} cursor-pointer text-truncate d-flex align-items-center gap-1 shadow-sm"
                                         title="{{ $evt['title'] }} ({{ $evt['start_time'] ?? '' }})">
                                        <i class="fa-solid {{ $icon }} fs-2xs flex-shrink-0"></i>
                                        <span class="text-truncate fw-semibold">{{ $evt['title'] }}</span>
                                    </div>
                                @empty
                                @endforelse
                            </div>

                            <!-- Bottom Subtle Indicator on Hover -->
                            <div class="fs-2xs text-body-secondary text-end opacity-0 mt-1">
                                <span class="text-indigo fw-medium">+ Klik jadwal</span>
                            </div>
                        </div>
                    @endfor

                    {{-- 3. Trailing Days for Next Month to Fill Grid to 35 / 42 Cells --}}
                    @php
                        $totalCellsSoFar = $startOffset + $totalDaysInMonth;
                        $remainingCells = (ceil($totalCellsSoFar / 7) * 7) - $totalCellsSoFar;
                    @endphp
                    @for ($j = 1; $j <= $remainingCells; $j++)
                        <div class="min-h-[110px] min-h-[130px] p-2 p-sm-2 bg-body-tertiary text-light opacity-60 user-select-none">
                            <div class="text-end fs-xs fw-medium text-body-secondary mb-1">
                                {{ $j }}
                            </div>
                        </div>
                    @endfor

                </div>

                <!-- Month View Legend Footer -->
                <div class="p-3 bg-body-tertiary border-top border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between gap-3 fs-xs">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="fw-bold text-body-secondary">Kategori:</span>
                        <span class="d-inline-flex align-items-center gap-2 text-indigo fw-medium">
                            <span class="w-2.5 h-2.5 rounded-pill btn-indigo"></span> Kapal (Vessel)
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 text-primary fw-medium">
                            <span class="w-2.5 h-2.5 rounded-pill bg-primary text-white"></span> Gate-In (Receiving)
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 text-success fw-medium">
                            <span class="w-2.5 h-2.5 rounded-pill bg-success text-white"></span> Gate-Out (Delivery)
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 text-warning fw-medium">
                            <span class="w-2.5 h-2.5 rounded-pill btn-amber"></span> Maintenance & PTI
                        </span>
                        <span class="d-inline-flex align-items-center gap-2 text-indigo fw-medium">
                            <span class="w-2.5 h-2.5 rounded-pill btn-indigo"></span> Operasional
                        </span>
                    </div>
                    <div class="text-body-secondary fs-2xs">
                        <i class="fa-solid fa-lightbulb text-warning me-1"></i> Klik sel tanggal untuk menambah jadwal cepat
                    </div>
                </div>
            </div>

            <!-- B. WEEK VIEW CONTAINER -->
            <div id="view-week-container" class="calendar-view {{ $selectedView == 'week' ? 'd-block' : 'd-none' }} bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <h2 class="fs-6 fw-bold text-body">Tampilan Jadwal Mingguan</h2>
                    <span class="fs-xs text-body-secondary">7 Hari Kedepan</span>
                </div>

                <div class="d-grid bs-cols-1 bs-md-cols-7 gap-3">
                    @for($w = 0; $w < 7; $w++)
                        @php
                            $targetWeekDate = date('Y-m-d', strtotime("+$w days"));
                            $dayName = date('D', strtotime($targetWeekDate));
                            $dayNum = date('d M', strtotime($targetWeekDate));
                            $wEvents = $eventsByDate[$targetWeekDate] ?? [];
                            $isWToday = ($targetWeekDate === $todayStr);
                        @endphp
                        <div class="rounded-3 border {{ $isWToday ? 'border border-primary-subtle surface-soft-indigo' : 'border border-secondary-subtle bg-body' }} p-3 d-flex flex-column h-100 min-h-[220px]">
                            <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-2 mb-2">
                                <span class="fs-xs fw-bold text-uppercase {{ $isWToday ? 'text-indigo' : 'text-body-secondary' }}">{{ $dayName }}</span>
                                <span class="fs-xs fw-bold {{ $isWToday ? 'btn-indigo text-white px-2 py-1 rounded-2' : 'text-body' }}">{{ $dayNum }}</span>
                            </div>
                            <div class="bs-stack-2 flex-grow-1 overflow-y-auto">
                                @forelse($wEvents as $wevt)
                                    <div onclick="showEventDetail({{ json_encode($wevt) }})" class="p-2 rounded-3 fs-xs bg-body-tertiary border border-secondary-subtle cursor-pointer">
                                        <div class="fw-bold text-body text-truncate">{{ $wevt['title'] }}</div>
                                        <div class="fs-2xs text-body-secondary mt-1 d-flex align-items-center justify-content-between">
                                            <span><i class="fa-regular fa-clock me-1"></i>{{ $wevt['start_time'] ?? '-' }}</span>
                                            <span class="fw-semibold text-indigo">{{ ucfirst($wevt['category']) }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-3 text-body-secondary fs-xs">
                                        <i class="fa-regular fa-calendar-xmark fs-5 d-block mb-1"></i>
                                        Kosong
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" onclick="openAddEventModalWithDate('{{ $targetWeekDate }}')" class="mt-2 w-100 py-1 fs-2xs fw-semibold text-indigo surface-soft-indigo rounded-3">
                                + Tambah
                            </button>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- C. DAY VIEW CONTAINER -->
            <div id="view-day-container" class="calendar-view {{ $selectedView == 'day' ? 'd-block' : 'd-none' }} bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div>
                        <h2 class="fs-6 fw-bold text-body">Agenda Hari Ini: {{ date('l, d F Y') }}</h2>
                        <p class="fs-xs text-body-secondary">Daftar seluruh aktivitas operasional yang dijadwalkan untuk hari ini.</p>
                    </div>
                    <button type="button" onclick="openAddEventModalWithDate('{{ $todayStr }}')" class="px-3 py-2 fs-xs fw-semibold text-white btn-indigo rounded-3">
                        + Tambah Jadwal Hari Ini
                    </button>
                </div>

                <div class="bs-stack-3">
                    @forelse($todayEvents as $devt)
                        <div onclick="showEventDetail({{ json_encode($devt) }})" class="p-3 rounded-3 border border-secondary-subtle bg-body cursor-pointer d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-6 flex-shrink-0">
                                    <i class="fa-solid {{ $devt['icon'] ?? 'fa-calendar' }}"></i>
                                </div>
                                <div>
                                    <h3 class="fs-sm fw-bold text-body">{{ $devt['title'] }}</h3>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1 fs-xs text-body-secondary">
                                        <span><i class="fa-regular fa-clock me-1 text-indigo"></i> {{ $devt['start_time'] ?? '08:00' }} - {{ $devt['end_time'] ?? '17:00' }}</span>
                                        <span>•</span>
                                        <span><i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $devt['location'] ?? 'Area Depo' }}</span>
                                        <span>•</span>
                                        <span><i class="fa-solid fa-building me-1 text-body-secondary"></i> {{ $devt['customer'] ?? 'Umum' }}</span>
                                    </div>
                                    @if(!empty($devt['description']))
                                        <p class="fs-xs text-body-secondary mt-2 bg-body-tertiary p-2 rounded-3">{{ $devt['description'] }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 align-self-end self-auto">
                                <span class="px-2 py-1 rounded-pill fs-xs fw-semibold {{ ($devt['status'] ?? '') == 'completed' ? 'surface-soft-emerald text-success border border-success-subtle' : (($devt['status'] ?? '') == 'in_progress' ? 'surface-soft-amber text-warning border border-warning-subtle' : 'surface-soft-cyan text-primary border border-info-subtle') }}">
                                    {{ strtoupper($devt['status'] ?? 'SCHEDULED') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 bg-body-tertiary rounded-3 border border-dashed border-secondary-subtle">
                            <i class="fa-regular fa-calendar-check fs-1 text-light mb-2 d-block"></i>
                            <h3 class="fs-sm fw-bold text-body-secondary">Tidak ada jadwal untuk hari ini</h3>
                            <p class="fs-xs text-body-secondary mt-1">Gunakan tombol di atas untuk menambahkan agenda baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- D. AGENDA / LIST VIEW CONTAINER -->
            <div id="view-list-container" class="calendar-view {{ $selectedView == 'list' ? 'd-block' : 'd-none' }} bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <h2 class="fs-6 fw-bold text-body">Daftar Seluruh Agenda Operasional</h2>
                    <span class="fs-xs fw-semibold px-2 py-1 rounded-3 bg-body-tertiary text-body-secondary">{{ count($filteredEvents) }} Jadwal Terdaftar</span>
                </div>

                <div class="bs-divide-y">
                    @forelse($filteredEvents as $levt)
                        <div onclick="showEventDetail({{ json_encode($levt) }})" class="py-3 px-3 rounded-3 cursor-pointer d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="w-10 h-10 rounded-3 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center fs-sm flex-shrink-0">
                                    <i class="fa-solid {{ $levt['icon'] ?? 'fa-calendar' }}"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <h3 class="fs-sm fw-bold text-body">{{ $levt['title'] }}</h3>
                                        <span class="fs-2xs fw-semibold px-2 py-1 rounded-pill bg-body-tertiary text-body-secondary text-uppercase">
                                            {{ $levt['category'] }}
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1 fs-xs text-body-secondary">
                                        <span><i class="fa-regular fa-calendar me-1 text-indigo"></i> {{ date('d M Y', strtotime($levt['start_date'])) }} ({{ $levt['start_time'] ?? '08:00' }})</span>
                                        <span>•</span>
                                        <span><i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $levt['location'] ?? 'Area Depo' }}</span>
                                        <span>•</span>
                                        <span><i class="fa-solid fa-user me-1 text-body-secondary"></i> PIC: {{ $levt['pic'] ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 align-self-end self-auto">
                                <span class="px-2 py-1 rounded-pill fs-xs fw-semibold {{ ($levt['status'] ?? '') == 'completed' ? 'surface-soft-emerald text-success' : (($levt['status'] ?? '') == 'in_progress' ? 'surface-soft-amber text-warning' : 'surface-soft-cyan text-primary') }}">
                                    {{ strtoupper($levt['status'] ?? 'SCHEDULED') }}
                                </span>
                                <i class="fa-solid fa-chevron-right fs-xs text-body-secondary"></i>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-body-secondary fs-sm">
                            Tidak ada jadwal yang cocok dengan filter yang dipilih.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Side: Sidebar Widgets (1 Column on XL) -->
        <div class="bs-stack-4">

            <!-- Widget 1: Today's Timeline Widget -->
            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-pill bg-success text-white animate-pulse"></span>
                        <h2 class="fs-sm fw-bold text-body">Agenda Hari Ini</h2>
                    </div>
                    <span class="fs-xs fw-medium text-body-secondary">{{ date('d M Y') }}</span>
                </div>

                <div class="bs-stack-3">
                    @forelse($todayEvents as $te)
                        <div onclick="showEventDetail({{ json_encode($te) }})" class="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary cursor-pointer">
                            <div class="d-flex align-items-center justify-content-between fs-xs text-body-secondary mb-1">
                                <span class="fw-semibold text-indigo"><i class="fa-regular fa-clock me-1"></i>{{ $te['start_time'] }}</span>
                                <span class="fs-2xs text-uppercase px-2 py-1 rounded-2 fw-bold bg-body text-body-secondary border border-secondary-subtle">{{ $te['category'] }}</span>
                            </div>
                            <h3 class="fs-xs fw-bold text-body line-clamp-1">{{ $te['title'] }}</h3>
                            <p class="fs-2xs text-body-secondary mt-1 text-truncate"><i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $te['location'] }}</p>
                        </div>
                    @empty
                        <div class="text-center py-3 text-body-secondary fs-xs">
                            <i class="fa-regular fa-calendar-check fs-3 text-light d-block mb-1"></i>
                            Tidak ada agenda terjadwal hari ini
                        </div>
                    @endforelse
                </div>

                <button type="button" onclick="openAddEventModalWithDate('{{ $todayStr }}')" class="w-100 py-2 fs-xs fw-semibold text-indigo surface-soft-indigo rounded-3">
                    + Jadwalkan Aktivitas Hari Ini
                </button>
            </div>

            <!-- Widget 2: Upcoming Vessel Arrivals (ETA) -->
            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 bs-stack-3">
                <div class="d-flex align-items-center justify-content-between border-bottom border-secondary-subtle pb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-ship text-primary"></i>
                        <h2 class="fs-sm fw-bold text-body">Jadwal Kapal Mendatang</h2>
                    </div>
                    <span class="fs-2xs fw-bold text-primary surface-soft-cyan px-2 py-1 rounded-pill">ETA</span>
                </div>

                <div class="bs-stack-3">
                    @forelse($upcomingVessels as $uv)
                        <div onclick="showEventDetail({{ json_encode($uv) }})" class="p-3 rounded-3 border border-secondary-subtle bg-body-tertiary cursor-pointer">
                            <div class="d-flex align-items-center justify-content-between fs-xs text-body-secondary mb-1">
                                <span class="fw-bold text-primary">{{ date('d M Y', strtotime($uv['start_date'])) }}</span>
                                <span class="fs-2xs fw-semibold text-body-secondary">{{ $uv['start_time'] }} WIB</span>
                            </div>
                            <h3 class="fs-xs fw-bold text-body line-clamp-1">{{ $uv['title'] }}</h3>
                            <div class="d-flex align-items-center justify-content-between fs-2xs text-body-secondary mt-2">
                                <span class="text-truncate max-w-[140px]"><i class="fa-solid fa-anchor me-1 text-body-secondary"></i>{{ $uv['customer'] }}</span>
                                <span class="px-2 py-1 rounded-2 fs-2xs fw-bold surface-soft-cyan text-primary">Dermaga</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-body-secondary fs-xs">
                            <i class="fa-solid fa-ship fs-3 text-light d-block mb-1"></i>
                            Tidak ada jadwal kapal terdekat
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Widget 3: Quick Action & Shortcuts -->
            <div class="rounded-4 p-3 text-white shadow position-relative overflow-hidden">
                <div class="position-relative z-10 bs-stack-3">
                    <div class="w-10 h-10 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i class="fa-solid fa-bolt fs-5"></i>
                    </div>
                    <div>
                        <h2 class="fs-sm fw-bold">Sinkronisasi Jadwal Gate</h2>
                        <p class="fs-xs text-indigo mt-1">Sinkronkan jadwal receiving dan delivery dengan antrean gate RFID depo secara otomatis.</p>
                    </div>
                    <div class="pt-2">
                        <button type="button" data-href="{{ route('super.container_receiving') }}" class="border-0 d-inline-flex align-items-center justify-content-center w-100 px-3 py-2 fs-xs fw-semibold text-indigo bg-body rounded-3 shadow-sm">
                            Buka Gate In / Receiving <i class="fa-solid fa-arrow-right ms-2 fs-2xs"></i>
                        </button>
                    </div>
                </div>
                <div class="position-absolute -right-6 -bottom-6 w-24 h-24 bg-body rounded-pill blur-xl pe-none"></div>
            </div>

        </div>

    </div>

</div>

<!-- ========================================================================= -->
<!-- MODALS SECTION                                                            -->
<!-- ========================================================================= -->

<!-- 1. Modal Tambah Jadwal Baru -->
<div id="addEventModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeAddEventModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-xl w-100 border border-secondary-subtle">
            <!-- Modal Header -->
            <div class="btn-indigo px-3 py-3 d-flex align-items-center justify-content-between text-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i class="fa-solid fa-calendar-plus fs-6"></i>
                    </div>
                    <div>
                        <h3 class="fs-6 fw-bold leading-6" id="modal-title">Tambah Jadwal / Event Baru</h3>
                        <p class="fs-xs text-indigo">Jadwalkan aktivitas operasional, kapal, atau pergerakan depo.</p>
                    </div>
                </div>
                <button type="button" onclick="closeAddEventModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('super.calendar_store') }}" method="POST" class="p-3 bs-stack-3">
                @csrf

                <!-- Judul Event -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Judul Agenda / Jadwal <span class="text-danger">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Kedatangan KM Meratus Jayapura (ETA)" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <!-- Kategori & Pelanggan -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Kategori Event <span class="text-danger">*</span></label>
                        <select name="category" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="vessel">🚢 Jadwal Kapal (Vessel)</option>
                            <option value="receiving">📥 Gate-In (Receiving)</option>
                            <option value="delivery">📤 Gate-Out (Delivery)</option>
                            <option value="maintenance">🔧 Maintenance & PTI</option>
                            <option value="operational">📋 Kegiatan Operasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Customer Terkait</label>
                        <select name="customer" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="Semua Pelanggan">Semua Pelanggan / Internal</option>
                            @foreach($customersList as $cName)
                                <option value="{{ $cName }}">{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tanggal & Jam Mulai -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="add_start_date" required value="{{ date('Y-m-d') }}" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Jam Mulai</label>
                        <input type="time" name="start_time" value="08:00" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <!-- Tanggal & Jam Selesai -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="add_end_date" value="{{ date('Y-m-d') }}" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Jam Selesai</label>
                        <input type="time" name="end_time" value="17:00" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <!-- Lokasi & PIC -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Lokasi / Dermaga / Blok CY</label>
                        <input type="text" name="location" placeholder="Contoh: Dermaga 3 / Block B" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Penanggung Jawab (PIC)</label>
                        <input type="text" name="pic" placeholder="Nama PIC Operasional" value="{{ auth()->user()?->name ?? 'Super Admin' }}" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <!-- Prioritas & Status -->
                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Prioritas</label>
                        <select name="priority" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="medium">Sedang (Medium)</option>
                            <option value="high">Tinggi (High Priority)</option>
                            <option value="low">Rendah (Low Priority)</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Status</label>
                        <select name="status" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="scheduled">Terjadwal (Scheduled)</option>
                            <option value="in_progress">Sedang Berjalan (In Progress)</option>
                            <option value="completed">Selesai (Completed)</option>
                        </select>
                    </div>
                </div>

                <!-- Deskripsi / Catatan -->
                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Catatan / Detail Instruksi</label>
                    <textarea name="description" rows="2" placeholder="Catatan tambahan, instruksi stacking, atau nomor segel..." class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
                </div>

                <!-- Modal Actions -->
                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                    <button type="button" onclick="closeAddEventModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. Modal Detail Event Jadwal -->
<div id="eventDetailModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-detail-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeEventDetailModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-lg w-100 border border-secondary-subtle">
            <!-- Modal Header with Dynamic Color -->
            <div id="detail-header" class="px-3 py-3 d-flex align-items-center justify-content-between text-white btn-indigo">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i id="detail-icon" class="fa-solid fa-calendar fs-6"></i>
                    </div>
                    <div>
                        <span id="detail-category-badge" class="fs-2xs fw-bold text-uppercase bg-body px-2 py-1 rounded-2">
                            VESSEL
                        </span>
                        <h3 class="fs-6 fw-bold lh-sm mt-1" id="detail-title">Judul Agenda</h3>
                    </div>
                </div>
                <button type="button" onclick="closeEventDetailModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <!-- Detail Content -->
            <div class="p-3 bs-stack-3">
                <!-- Info Badges Row -->
                <div class="d-grid bs-cols-2 gap-3 bg-body-tertiary p-3 rounded-4 border border-secondary-subtle">
                    <div>
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">WAKTU & TANGGAL</span>
                        <div class="fs-xs fw-bold text-body mt-1" id="detail-date-time">
                            22 Sep 2026 (08:00 - 17:00)
                        </div>
                    </div>
                    <div>
                        <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block">STATUS</span>
                        <span id="detail-status" class="d-inline-block mt-1 fs-xs fw-bold px-2 py-1 rounded-pill surface-soft-emerald text-success">
                            SCHEDULED
                        </span>
                    </div>
                </div>

                <!-- Info List -->
                <div class="bs-stack-2 fs-xs text-body-secondary">
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-building"></i></span>
                        <span class="fw-semibold text-body-secondary w-24">Customer:</span>
                        <span class="fw-bold text-body" id="detail-customer">PT Meratus Line</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-location-dot text-danger"></i></span>
                        <span class="fw-semibold text-body-secondary w-24">Lokasi / Dermaga:</span>
                        <span class="fw-bold text-body" id="detail-location">Dermaga 3 Tanjung Perak</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-user-tie text-indigo"></i></span>
                        <span class="fw-semibold text-body-secondary w-24">PIC Operasional:</span>
                        <span class="fw-bold text-body" id="detail-pic">Budi Santoso</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="w-6 text-center text-body-secondary"><i class="fa-solid fa-triangle-exclamation text-warning"></i></span>
                        <span class="fw-semibold text-body-secondary w-24">Prioritas:</span>
                        <span class="fw-bold text-uppercase" id="detail-priority">HIGH</span>
                    </div>
                </div>

                <!-- Deskripsi / Notes -->
                <div class="bg-body-tertiary p-3 rounded-4 border border-secondary-subtle">
                    <span class="fs-2xs fw-bold text-uppercase text-body-secondary d-block mb-1">CATATAN & INSTRUKSI</span>
                    <p class="fs-xs text-body-secondary lh-lg" id="detail-description">
                        Tidak ada catatan tambahan.
                    </p>
                </div>

                <!-- Action Buttons in Detail Modal -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary-subtle">
                    <!-- Form Hapus Event -->
                    <form id="deleteEventForm" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini dari kalender?');">
                        @csrf
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="px-3 py-2 fs-xs fw-semibold text-danger surface-soft-rose rounded-3">
                            <i class="fa-solid fa-trash me-2"></i> Hapus
                        </button>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <button type="button" onclick="openEditEventModalFromDetail()" class="px-3 py-2 fs-xs fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                            <i class="fa-solid fa-pen-to-square me-2"></i> Edit
                        </button>
                        <button type="button" onclick="closeEventDetailModal()" class="px-3 py-2 fs-xs fw-bold text-white btn-indigo rounded-3">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Modal Edit Jadwal -->
<div id="editEventModal" class="position-fixed inset-0 z-50 d-none overflow-y-auto" aria-labelledby="modal-edit-title" role="dialog" aria-modal="true">
    <div class="d-flex align-items-center justify-content-center min-vh-100 px-3 pt-3 pb-3 text-center d-sm-block p-sm-0">
        <div class="position-fixed inset-0 app-modal-backdrop backdrop-blur-xs" onclick="closeEditEventModal()"></div>
        <span class="d-none d-sm-inline-block align-middle vh-100" aria-hidden="true">&#8203;</span>

        <div class="d-inline-block align-bottom bg-body rounded-4 text-start overflow-hidden shadow-lg my-sm-5 align-middle max-w-xl w-100 border border-secondary-subtle">
            <div class="bg-dark text-white px-3 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-9 h-9 rounded-3 bg-body d-flex align-items-center justify-content-center text-white">
                        <i class="fa-solid fa-pen-to-square fs-6"></i>
                    </div>
                    <div>
                        <h3 class="fs-6 fw-bold leading-6">Edit Jadwal Operasional</h3>
                        <p class="fs-xs text-body-secondary">Perbarui tanggal, waktu, atau penanggung jawab agenda.</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditEventModal()" class="text-white p-2 rounded-3">
                    <i class="fa-solid fa-xmark fs-5"></i>
                </button>
            </div>

            <form id="editEventForm" method="POST" class="p-3 bs-stack-3">
                @csrf
                <input type="hidden" name="_method" value="PUT">

                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Judul Agenda / Jadwal <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="edit_title" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Kategori Event <span class="text-danger">*</span></label>
                        <select name="category" id="edit_category" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="vessel">🚢 Jadwal Kapal (Vessel)</option>
                            <option value="receiving">📥 Gate-In (Receiving)</option>
                            <option value="delivery">📤 Gate-Out (Delivery)</option>
                            <option value="maintenance">🔧 Maintenance & PTI</option>
                            <option value="operational">📋 Kegiatan Operasional</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Customer Terkait</label>
                        <select name="customer" id="edit_customer" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="Semua Pelanggan">Semua Pelanggan / Internal</option>
                            @foreach($customersList as $cName)
                                <option value="{{ $cName }}">{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="edit_start_date" required class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Jam Mulai</label>
                        <input type="time" name="start_time" id="edit_start_time" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="edit_end_date" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Jam Selesai</label>
                        <input type="time" name="end_time" id="edit_end_time" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Lokasi / Dermaga / Blok CY</label>
                        <input type="text" name="location" id="edit_location" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Penanggung Jawab (PIC)</label>
                        <input type="text" name="pic" id="edit_pic" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3">
                    </div>
                </div>

                <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Prioritas</label>
                        <select name="priority" id="edit_priority" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="medium">Sedang (Medium)</option>
                            <option value="high">Tinggi (High Priority)</option>
                            <option value="low">Rendah (Low Priority)</option>
                        </select>
                    </div>
                    <div>
                        <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Status</label>
                        <select name="status" id="edit_status" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3 cursor-pointer">
                            <option value="scheduled">Terjadwal (Scheduled)</option>
                            <option value="in_progress">Sedang Berjalan (In Progress)</option>
                            <option value="completed">Selesai (Completed)</option>
                            <option value="cancelled">Dibatalkan (Cancelled)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-1">Catatan / Detail Instruksi</label>
                    <textarea name="description" id="edit_description" rows="2" class="w-100 px-3 py-2 fs-sm bg-body-tertiary border border-secondary-subtle rounded-3"></textarea>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top border-secondary-subtle">
                    <button type="button" onclick="closeEditEventModal()" class="px-3 py-2 fs-sm fw-semibold text-body-secondary bg-body-tertiary rounded-3">
                        Batal
                    </button>
                    <button type="submit" class="px-3 py-2 fs-sm fw-bold text-white btn-indigo rounded-3 shadow-sm shadow-indigo-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Interactivity -->
<script>
    let currentSelectedEvent = null;

    // --- Switch Calendar View ---
    function switchView(viewName) {
        document.querySelectorAll('.calendar-view').forEach(v => {
            v.classList.add('d-none');
            v.classList.remove('block');
        });

        document.querySelectorAll('.view-tab-btn').forEach(btn => {
            btn.classList.remove('bg-white', 'text-indigo', 'shadow-sm');
            btn.classList.add('text-body-secondary');
        });

        const targetView = document.getElementById('view-' + viewName + '-container');
        const targetTab = document.getElementById('tab-' + viewName);

        if (targetView) {
            targetView.classList.remove('d-none');
            targetView.classList.add('block');
        }

        if (targetTab) {
            targetTab.classList.remove('text-body-secondary');
            targetTab.classList.add('bg-white', 'text-indigo', 'shadow-sm');
        }

        const activeInput = document.getElementById('activeViewInput');
        if (activeInput) activeInput.value = viewName;
    }

    // --- Add Event Modal ---
    function openAddEventModal() {
        document.getElementById('addEventModal').classList.remove('d-none');
    }

    function openAddEventModalWithDate(dateStr) {
        const startDateInput = document.getElementById('add_start_date');
        const endDateInput = document.getElementById('add_end_date');
        if (startDateInput) startDateInput.value = dateStr;
        if (endDateInput) endDateInput.value = dateStr;
        openAddEventModal();
    }

    function closeAddEventModal() {
        document.getElementById('addEventModal').classList.add('d-none');
    }

    function handleCellClick(event, dateStr) {
        // Only open if clicking on empty cell area
        if (event.target.closest('button') || event.target.closest('[onclick^="showEventDetail"]')) {
            return;
        }
        openAddEventModalWithDate(dateStr);
    }

    // --- Event Detail Modal ---
    function showEventDetail(eventObj) {
        currentSelectedEvent = eventObj;

        document.getElementById('detail-title').innerText = eventObj.title || 'Detail Jadwal';
        document.getElementById('detail-category-badge').innerText = (eventObj.category || 'EVENT').toUpperCase();
        document.getElementById('detail-customer').innerText = eventObj.customer || 'Semua Pelanggan';
        document.getElementById('detail-location').innerText = eventObj.location || 'Area Depo';
        document.getElementById('detail-pic').innerText = eventObj.pic || '-';
        document.getElementById('detail-priority').innerText = (eventObj.priority || 'MEDIUM').toUpperCase();
        document.getElementById('detail-description').innerText = eventObj.description || 'Tidak ada catatan tambahan.';
        document.getElementById('detail-date-time').innerText = (eventObj.start_date || '') + ' (' + (eventObj.start_time || '08:00') + ' - ' + (eventObj.end_time || '17:00') + ')';
        
        const statusEl = document.getElementById('detail-status');
        statusEl.innerText = (eventObj.status || 'SCHEDULED').toUpperCase();

        // Header and Icon styling
        const headerEl = document.getElementById('detail-header');
        const iconEl = document.getElementById('detail-icon');
        iconEl.className = 'fa-solid ' + (eventObj.icon || 'fa-calendar') + 'fs-6';

        const bgMap = {
            'vessel': 'btn-indigo',
            'receiving': 'bg-primary text-white',
            'delivery': 'bg-success text-white',
            'maintenance': 'btn-amber',
            'operational': 'btn-indigo'
        };
        headerEl.className = 'px-3 py-3 d-flex align-items-center justify-content-between text-white' + (bgMap[eventObj.category] || 'btn-indigo');

        // Setup delete form action
        const deleteForm = document.getElementById('deleteEventForm');
        deleteForm.action = '/super/calendar/' + encodeURIComponent(eventObj.id) + '/delete';

        document.getElementById('eventDetailModal').classList.remove('d-none');
    }

    function closeEventDetailModal() {
        document.getElementById('eventDetailModal').classList.add('d-none');
    }

    // --- Edit Event Modal ---
    function openEditEventModalFromDetail() {
        if (!currentSelectedEvent) return;
        closeEventDetailModal();

        const evt = currentSelectedEvent;
        document.getElementById('edit_title').value = evt.title || '';
        document.getElementById('edit_category').value = evt.category || 'vessel';
        document.getElementById('edit_customer').value = evt.customer || 'Semua Pelanggan';
        document.getElementById('edit_start_date').value = evt.start_date || '';
        document.getElementById('edit_start_time').value = evt.start_time || '08:00';
        document.getElementById('edit_end_date').value = evt.end_date || evt.start_date || '';
        document.getElementById('edit_end_time').value = evt.end_time || '17:00';
        document.getElementById('edit_location').value = evt.location || '';
        document.getElementById('edit_pic').value = evt.pic || '';
        document.getElementById('edit_priority').value = evt.priority || 'medium';
        document.getElementById('edit_status').value = evt.status || 'scheduled';
        document.getElementById('edit_description').value = evt.description || '';

        const editForm = document.getElementById('editEventForm');
        editForm.action = '/super/calendar/' + encodeURIComponent(evt.id) + '/update';

        document.getElementById('editEventModal').classList.remove('d-none');
    }

    function closeEditEventModal() {
        document.getElementById('editEventModal').classList.add('d-none');
    }

    // Close modal on Escape key
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAddEventModal();
            closeEventDetailModal();
            closeEditEventModal();
        }
    });
</script>
@endsection

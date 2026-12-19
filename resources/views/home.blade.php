@extends('layouts.main')
@section('title', $title)
@section('content')
{{--  --}}
<div class="position-relative isolate overflow-hidden bg-dark text-white py-3 py-sm-5">
  <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&crop=focalpoint&fp-y=.8&w=2830&h=1500&q=80&blend=111827&sat=-100&exp=15&blend-mode=multiply" alt="" class="position-absolute inset-0 -z-10 size-full object-cover object-right object-center" />
  <div aria-hidden="true" class="d-none position-absolute -top-10 right-1/2 -z-10 me-sm-5 d-sm-block blur-3xl">
    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="aspect-1097/845 w-274.25 opacity-20"></div>
  </div>
  <div aria-hidden="true" class="position-absolute -top-52 left-1/2 -z-10 blur-3xl -top-112 ms-sm-5">
    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="aspect-1097/845 w-274.25 opacity-20"></div>
  </div>
  <div class="mx-auto max-w-7xl px-3 px-lg-5">
    <div class="mx-auto max-w-2xl mx-lg-0">
      <h2 class="display-6 fw-semibold text-white text-7xl">Work with us</h2>
      <p class="mt-3 fs-5 fw-medium text-pretty text-light text-xl/8">Anim aute id magna aliqua ad ad non deserunt sunt. Qui irure qui lorem cupidatat commodo. Elit sunt amet fugiat veniam occaecat fugiat.</p>
    </div>
    <div class="mx-auto mt-3 max-w-2xl mx-lg-0 max-w-none">
      <div class="d-grid bs-cols-1 gap-x-8 gap-y-6 text-base/7 fw-semibold text-white bs-sm-cols-2 d-md-flex gap-x-10">
        <a href="#">Open roles <span aria-hidden="true">&rarr;</span></a>
        <a href="#">Internship program <span aria-hidden="true">&rarr;</span></a>
        <a href="#">Our values <span aria-hidden="true">&rarr;</span></a>
        <a href="#">Meet our leadership <span aria-hidden="true">&rarr;</span></a>
      </div>
      <dl class="mt-3 d-grid bs-cols-1 gap-3 mt-sm-5 bs-sm-cols-2 bs-lg-cols-4">
        <div class="d-flex flex-column-reverse gap-1">
          <dt class="text-base/7 text-light">Offices worldwide</dt>
          <dd class="fs-1 fw-semibold text-white">12</dd>
        </div>
        <div class="d-flex flex-column-reverse gap-1">
          <dt class="text-base/7 text-light">Full-time colleagues</dt>
          <dd class="fs-1 fw-semibold text-white">300+</dd>
        </div>
        <div class="d-flex flex-column-reverse gap-1">
          <dt class="text-base/7 text-light">Hours per week</dt>
          <dd class="fs-1 fw-semibold text-white">40</dd>
        </div>
        <div class="d-flex flex-column-reverse gap-1">
          <dt class="text-base/7 text-light">Paid time off</dt>
          <dd class="fs-1 fw-semibold text-white">Unlimited</dd>
        </div>
      </dl>
    </div>
  </div>
</div>
{{--  --}}
<div class="bg-body-tertiary">
  <div class="mx-auto max-w-7xl px-3 px-sm-4 px-lg-5">
    <div class="mx-auto max-w-2xl py-3 py-sm-5 max-w-none py-lg-5">
      <h2 class="text-center fs-2 fw-bold text-body">Jasa Kami</h2>
      <div class="mt-3 bs-stack-5 d-lg-grid bs-lg-cols-3 bs-stack-0 gap-x-6">
        <div class="group position-relative">
          <img src="{{ asset('images/home/stuffing-stripping.png') }}" alt="Desk with leather desk pad, walnut desk organizer, wireless keyboard and mouse, and porcelain mug." class="w-100 rounded-3 bg-body object-cover max-sm:h-80 aspect-2/1 aspect-square" />
          <h3 class="mt-3 fs-sm text-body-secondary">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              Petikemas
            </a>
          </h3>
          <p class="fs-6 fw-semibold text-body">Stuffing, Stripping & Stacking</p>
        </div>
        <div class="group position-relative">
          <img src="{{ asset('images/home/gudang.jpeg') }}" alt="Wood table with porcelain mug, leather journal, brass pen, leather key ring, and a houseplant." class="w-100 rounded-3 bg-body object-cover max-sm:h-80 aspect-2/1 aspect-square" />
          <h3 class="mt-3 fs-sm text-body-secondary">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              Bangunan
            </a>
          </h3>
          <p class="fs-6 fw-semibold text-body">Gudang</p>
        </div>
        <div class="group position-relative">
          <img src="{{ asset('images/home/cy.png') }}" alt="Collection of four insulated travel bottles on wooden shelf." class="w-100 rounded-3 bg-body object-cover max-sm:h-80 aspect-2/1 aspect-square" />
          <h3 class="mt-3 fs-sm text-body-secondary">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              Depo 5000 & Depo 5000
            </a>
          </h3>
          <p class="fs-6 fw-semibold text-body">CY</p>
        </div>
      </div>
    </div>
  </div>
</div>
{{--  --}}
<div class="bg-body">
  <div class="mx-auto d-grid max-w-2xl bs-cols-1 align-items-center gap-x-8 gap-y-16 px-3 py-3 px-sm-4 py-sm-5 max-w-7xl bs-lg-cols-2 px-lg-5">
    <div>
      <h2 class="fs-2 fw-bold text-body fs-1">Spesifikasi 20 Feet</h2>
      <p class="mt-3 text-body-secondary">The walnut wood card tray is precision milled to perfectly fit a stack of Focus cards. The powder coated steel divider separates active cards from new ones, or can be used to archive important task lists.</p>

      <dl class="mt-3 d-grid bs-cols-1 gap-x-6 gap-y-10 bs-sm-cols-2 gap-y-16 gap-x-8">
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Origin</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Designed by Good Goods, Inc.</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Material</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Solid walnut base with rare earth magnets and powder coated steel card cover</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Dimensions</dt>
          <dd class="mt-2 fs-sm text-body-secondary">6.25&quot; x 3.55&quot; x 1.15&quot;</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Finish</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Hand sanded and finished with natural oil</dd>
        </div>
      </dl>
    </div>
    <div class="d-grid bs-cols-2 grid-rows-2 gap-3 gap-sm-4 gap-lg-5">
      <img src="{{ asset('images/home/20_feet_1.png') }}" alt="container 20 feet 1" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_2.png') }}" alt="container 20 feet 2" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_3.png') }}" alt="container 20 feet 3" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_4.png') }}" alt="container 20 feet 4" class="rounded-3 bg-body-tertiary" />
    </div>
  </div>
</div>
{{--  --}}
<div class="bg-body">
  <div class="mx-auto d-grid max-w-2xl bs-cols-1 align-items-center gap-x-8 gap-y-16 px-3 py-3 px-sm-4 py-sm-5 max-w-7xl bs-lg-cols-2 px-lg-5">
    <div class="d-grid bs-cols-2 grid-rows-2 gap-3 gap-sm-4 gap-lg-5">
      <img src="{{ asset('images/home/20_feet_1.png') }}" alt="container 20 feet 1" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_2.png') }}" alt="container 20 feet 2" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_3.png') }}" alt="container 20 feet 3" class="rounded-3 bg-body-tertiary" />
      <img src="{{ asset('images/home/20_feet_4.png') }}" alt="container 20 feet 4" class="rounded-3 bg-body-tertiary" />
    </div>
    <div>
      <h2 class="fs-2 fw-bold text-body fs-1">Spesifikasi 40 Feet</h2>
      <p class="mt-3 text-body-secondary">The walnut wood card tray is precision milled to perfectly fit a stack of Focus cards. The powder coated steel divider separates active cards from new ones, or can be used to archive important task lists.</p>

      <dl class="mt-3 d-grid bs-cols-1 gap-x-6 gap-y-10 bs-sm-cols-2 gap-y-16 gap-x-8">
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Origin</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Designed by Good Goods, Inc.</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Material</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Solid walnut base with rare earth magnets and powder coated steel card cover</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Dimensions</dt>
          <dd class="mt-2 fs-sm text-body-secondary">6.25&quot; x 3.55&quot; x 1.15&quot;</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Finish</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Hand sanded and finished with natural oil</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Includes</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Wood card tray and 3 refill packs</dd>
        </div>
        <div class="border-top border-secondary-subtle pt-3">
          <dt class="fw-medium text-body">Considerations</dt>
          <dd class="mt-2 fs-sm text-body-secondary">Made from natural materials. Grain and color vary with each item.</dd>
        </div>
      </dl>
    </div>
  </div>
</div>
{{--  --}}
{{-- <div class="max-w-360 mx-auto">
    <div class="container mx-auto min-h-[835px] py-3 py-[120px]">
        <h1 class="min-h-[48px] font-inter-meratus text-dark-blue-meratus fw-bold fs-1 display-6">68 Tahun Bersama Indonesia</h1>
        <div class="position-relative mt-3 bs-stack-4 mt-[70px]">
            <div>
                <div class="px-md-5">
                    <div class="d-flex justify-content-around">
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-container-logistic-center-1669016430.svg" alt="Container Logistic Center">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">20+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Container Logistic Center</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-group-796-1669016287.svg" alt="Jaringan Agen">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">40+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Jaringan Agen</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-routes-1669016239.svg" alt="Routes">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">45+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Routes</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-strong-vessel-1669016210.svg" alt="Kapal">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">100+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Kapal</p>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="px-md-5">
                    <div class="d-flex justify-content-around">
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-ports-of-call-1669016409.svg" alt="Ports of Call in SEA">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">120+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Ports of Call in SEA</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-employee-1669016510.svg" alt="Employees">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">5.000+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Employees</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-fleet-capacity-1669016375.svg" alt="Fleet capacity">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">70K+ TEUs</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Fleet capacity</p>
                        </div>
                        <div class="d-flex flex-column w-20 w-100 align-items-center">
                            <div class="h-20 p-2 h-[105px] d-flex justify-content-between justify-content-md-center align-items-end">
                                <img class="h-20 object-contain" src="/storage/short-information-resource/meratus-icon-trucking-1669016488.svg" alt="Truk">
                            </div>
                            <h2 class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-bold text-dark-blue-meratus text-center">600+</h2>
                            <p class="mt-1 fs-xs mt-md-2 fs-6 font-inter-meratus fw-normal text-dark-blue-meratus text-center">Truk</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p class="mt-3 mt-md-5 font-inter-meratus text-dark-blue-meratus fw-normal text-medium fs-3 text-start">Meratus adalah perusahaan pertama yang mengintegrasikan pelayaran dan logistik di Indonesia. Dilengkapi dengan jaringan yang tersebar di penjuru Nusantara hingga Dunia, kami membantu para pelanggan kami untuk mengembangkan bisnisnya secara global.</p>
        <a href="/id/guest/about-us" target="_blank" class="d-flex align-items-center gap-2 mt-[40px]h-[30px] mt-3 mt-[60px] min-w-[216px] w-fit bg-red-meratus min-h-[48px] px-[24px] font-inter-meratus fw-bold text-white fs-sm rounded-2"><span>Pelajari Lebih Lanjut</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"></path></svg></a>
    </div>
</div> --}}
{{--  --}}
<div class="position-relative isolate bg-dark text-white px-3 py-3 py-sm-5 px-lg-5">
  <div aria-hidden="true" class="position-absolute inset-x-0 -top-3 -z-10 overflow-hidden px-3 blur-3xl">
    <div style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)" class="mx-auto aspect-1155/678 w-288.75 opacity-20"></div>
  </div>
  <div class="mx-auto max-w-4xl text-center">
    <h2 class="text-base/7 fw-semibold text-indigo">Harga</h2>
    <p class="mt-2 display-6 fw-semibold text-balance text-white text-6xl">Pilih paket untuk Anda</p>
  </div>
  <p class="mx-auto mt-3 max-w-2xl text-center fs-5 fw-medium text-pretty text-body-secondary text-xl/8">Pilih paket terjangkau yang dilengkapi dengan fitur terbaik.</p>
  <div class="mx-auto mt-3 d-grid max-w-lg bs-cols-1 align-items-center gap-y-6 mt-sm-5 gap-y-0 max-w-4xl bs-lg-cols-2">
    <div class="rounded-4 rounded-t-3xl bg-body p-3 mx-sm-5 rounded-b-none p-sm-5 mx-lg-0 rounded-tr-none rounded-bl-3xl">
      <h3 id="tier-hobby" class="text-base/7 fw-semibold text-indigo">Stuffing</h3>
      <p class="mt-3 d-flex align-items-baseline gap-x-2">
        <span class="display-6 fw-semibold text-white">Rp100.000</span>
        <span class="fs-6 text-body-secondary">/box</span>
      </p>
      <p class="mt-3 text-base/7 text-light">The perfect plan if you&#039;re just getting started with our product.</p>
      <ul role="list" class="mt-3 bs-stack-3 text-sm/6 text-light mt-sm-5">
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          25 products
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Up to 10,000 subscribers
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Advanced analytics
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          24-hour support response time
        </li>
      </ul>
      <a href="#" aria-describedby="tier-hobby" class="mt-3 d-block rounded-2 bg-body px-3 py-2 text-center fs-sm fw-semibold text-white inset-ring inset-ring-white/5 mt-sm-5">Hubungi Kami</a>
    </div>
    <div class="position-relative rounded-4 bg-dark text-white p-3 p-sm-5">
      <h3 id="tier-enterprise" class="text-base/7 fw-semibold text-indigo">Stripping</h3>
      <p class="mt-3 d-flex align-items-baseline gap-x-2">
        <span class="display-6 fw-semibold text-white">Rp100.000</span>
        <span class="fs-6 text-body-secondary">/box</span>
      </p>
      <p class="mt-3 text-base/7 text-light">Dedicated support and infrastructure for your company.</p>
      <ul role="list" class="mt-3 bs-stack-3 text-sm/6 text-light mt-sm-5">
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Unlimited products
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Unlimited subscribers
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Advanced analytics
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Dedicated support representative
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Marketing automations
        </li>
        <li class="d-flex gap-x-3">
          <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="h-6 w-5 flex-none text-indigo">
            <path d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" fill-rule="evenodd" />
          </svg>
          Custom integrations
        </li>
      </ul>
      <a href="#" aria-describedby="tier-enterprise" class="mt-3 d-block rounded-2 btn-indigo px-3 py-2 text-center fs-sm fw-semibold text-white mt-sm-5">Hubungi Kami</a>
    </div>
  </div>
</div>
{{--  --}}
<div class="bg-body py-3 py-sm-5">
  <div class="mx-auto max-w-7xl px-3 px-lg-5">
    <dl class="d-grid bs-cols-1 gap-x-8 gap-y-16 text-center bs-lg-cols-3">
      <div class="mx-auto d-flex max-w-xs flex-column gap-y-4">
        <dt class="fs-4 text-body-secondary">Stuffing</dt>
        <dd class="order-first fs-2 fw-semibold text-body display-6">1000</dd>
      </div>
      <div class="mx-auto d-flex max-w-xs flex-column gap-y-4">
        <dt class="fs-4 text-body-secondary">Stripping</dt>
        <dd class="order-first fs-2 fw-semibold text-body display-6">1000</dd>
      </div>
      <div class="mx-auto d-flex max-w-xs flex-column gap-y-4">
        <dt class="fs-4 text-body-secondary">Stacking</dt>
        <dd class="order-first fs-2 fw-semibold text-body display-6">1000</dd>
      </div>
    </dl>
  </div>
</div>
{{--  --}}
<div class="bg-dark text-white py-3 py-sm-5">
  <div class="mx-auto max-w-7xl px-3 px-lg-5">
    <div class="mx-auto max-w-2xl mx-lg-0">
      <h2 class="fs-1 fw-semibold text-pretty text-white display-6">Terbaru</h2>
      <p class="mt-2 text-lg/8 text-light">Kenali pelanggan Kami</p>
    </div>
    <div class="mx-auto mt-3 d-grid max-w-2xl bs-cols-1 gap-x-8 gap-y-16 border-top border-secondary-subtle pt-3 mt-sm-5 pt-sm-5 mx-lg-0 max-w-none bs-lg-cols-3">
      <article class="d-flex max-w-xl flex-column align-items-start justify-content-between">
        <div class="d-flex align-items-center gap-x-4 fs-xs">
          <time datetime="2020-03-16" class="text-body-secondary">Mar 16, 2020</time>
          <a href="#" class="position-relative z-10 rounded-pill app-modal-backdrop px-3 py-2 fw-medium text-light">Marketing</a>
        </div>
        <div class="group position-relative flex-grow-1">
          <h3 class="mt-3 text-lg/6 fw-semibold text-white">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              Boost your conversion rate
            </a>
          </h3>
          <p class="mt-3 line-clamp-3 text-sm/6 text-body-secondary">Illo sint voluptas. Error voluptates culpa eligendi. Hic vel totam vitae illo. Non aliquid explicabo necessitatibus unde. Sed exercitationem placeat consectetur nulla deserunt vel. Iusto corrupti dicta.</p>
        </div>
        <div class="position-relative mt-3 d-flex align-items-center gap-x-4 justify-self-end">
          <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-pill bg-dark text-white" />
          <div class="text-sm/6">
            <p class="fw-semibold text-white">
              <a href="#">
                <span class="position-absolute inset-0"></span>
                Michael Foster
              </a>
            </p>
            <p class="text-body-secondary">Co-Founder / CTO</p>
          </div>
        </div>
      </article>
      <article class="d-flex max-w-xl flex-column align-items-start justify-content-between">
        <div class="d-flex align-items-center gap-x-4 fs-xs">
          <time datetime="2020-03-10" class="text-body-secondary">Mar 10, 2020</time>
          <a href="#" class="position-relative z-10 rounded-pill app-modal-backdrop px-3 py-2 fw-medium text-light">Sales</a>
        </div>
        <div class="group position-relative flex-grow-1">
          <h3 class="mt-3 text-lg/6 fw-semibold text-white">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              How to use search engine optimization to drive sales
            </a>
          </h3>
          <p class="mt-3 line-clamp-3 text-sm/6 text-body-secondary">Optio cum necessitatibus dolor voluptatum provident commodi et. Qui aperiam fugiat nemo cumque.</p>
        </div>
        <div class="position-relative mt-3 d-flex align-items-center gap-x-4 justify-self-end">
          <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-pill bg-dark text-white" />
          <div class="text-sm/6">
            <p class="fw-semibold text-white">
              <a href="#">
                <span class="position-absolute inset-0"></span>
                Lindsay Walton
              </a>
            </p>
            <p class="text-body-secondary">Front-end Developer</p>
          </div>
        </div>
      </article>
      <article class="d-flex max-w-xl flex-column align-items-start justify-content-between">
        <div class="d-flex align-items-center gap-x-4 fs-xs">
          <time datetime="2020-02-12" class="text-body-secondary">Feb 12, 2020</time>
          <a href="#" class="position-relative z-10 rounded-pill app-modal-backdrop px-3 py-2 fw-medium text-light">Business</a>
        </div>
        <div class="group position-relative flex-grow-1">
          <h3 class="mt-3 text-lg/6 fw-semibold text-white">
            <a href="#">
              <span class="position-absolute inset-0"></span>
              Improve your customer experience
            </a>
          </h3>
          <p class="mt-3 line-clamp-3 text-sm/6 text-body-secondary">Cupiditate maiores ullam eveniet adipisci in doloribus nulla minus. Voluptas iusto libero adipisci rem et corporis. Nostrud sint anim sunt aliqua. Nulla eu labore irure incididunt velit cillum quis magna dolore.</p>
        </div>
        <div class="position-relative mt-3 d-flex align-items-center gap-x-4 justify-self-end">
          <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-pill bg-dark text-white" />
          <div class="text-sm/6">
            <p class="fw-semibold text-white">
              <a href="#">
                <span class="position-absolute inset-0"></span>
                Tom Cook
              </a>
            </p>
            <p class="text-body-secondary">Director of Product</p>
          </div>
        </div>
      </article>
    </div>
  </div>
</div>
{{--  --}}
<section class="position-relative isolate overflow-hidden bg-body px-3 py-3 py-sm-5 px-lg-5">
  <div class="position-absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,var(--color-indigo-100),white)] opacity-20"></div>
  <div class="position-absolute inset-y-0 right-1/2 -z-10 me-3 w-[200%] skew-x-[-30deg] bg-body shadow-lg shadow-indigo-600/10 me-sm-5 me-lg-0 me-xl-5"></div>
  <div class="mx-auto max-w-2xl max-w-4xl">
    <img src="{{ asset('images/CSS _ logo with text.png') }}" alt="PT. Cipta Sinergi Sejahtera" class="logo-light mx-auto h-12" />
    <img src="{{ asset('images/your-company-logo-with-text-white.png') }}" alt="PT. Cipta Sinergi Sejahtera" class="logo-dark mx-auto h-12" />
    <figure class="mt-3">
      <blockquote class="text-center text-xl/8 fw-semibold text-body text-2xl/9">
        <p>“Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo expedita voluptas culpa sapiente alias molestiae. Numquam corrupti in laborum sed rerum et corporis.”</p>
      </blockquote>
      <figcaption class="mt-3">
        <img src="{{ asset('images/person/i-kadek-kertha-laksana.jpeg') }}" alt="I Kadek Kertha Laksana" class="mx-auto size-10 rounded-pill" />
        <div class="mt-3 d-flex align-items-center justify-content-center gap-3 fs-6">
          <div class="fw-semibold text-body">I Kadek Kertha Laksana</div>
          <svg viewBox="0 0 2 2" width="3" height="3" aria-hidden="true" class="fill-gray-900">
            <circle r="1" cx="1" cy="1" />
          </svg>
          <div class="text-body-secondary">President Directors of PT Cipta Sinergi Sejahtera</div>
        </div>
      </figcaption>
    </figure>
  </div>
</section>
{{--  --}}
<div class="position-relative isolate overflow-hidden bg-dark text-white px-3 pt-3 shadow-lg px-sm-5 pt-md-5 d-lg-flex gap-x-20 px-lg-5 pt-lg-0">
  <svg viewBox="0 0 1024 1024" aria-hidden="true" class="position-absolute top-1/2 left-1/2 -z-10 size-256 mask-[radial-gradient(closest-side,white,transparent)] left-full -ml-80 ms-lg-0">
    <circle r="512" cx="512" cy="512" fill="url(#759c1415-0410-454c-8f7c-9a820de03641)" fill-opacity="0.7" />
    <defs>
      <radialGradient id="759c1415-0410-454c-8f7c-9a820de03641">
        <stop stop-color="#7775D6" />
        <stop offset="1" stop-color="#E935C1" />
      </radialGradient>
    </defs>
  </svg>
  <div class="mx-auto max-w-md text-center mx-lg-0 flex-auto py-lg-5 text-lg-start">
    <h2 class="fs-2 fw-semibold text-balance text-white fs-1">Tingkatkan produktivitas Anda. Mulai gunakan aplikasi kami hari ini</h2>
    <p class="mt-3 text-lg/8 text-pretty text-light">Ac euismod vel sit maecenas id pellentesque eu sed consectetur. Malesuada adipiscing sagittis vel nulla.</p>
    <div class="mt-3 d-flex align-items-center justify-content-center gap-x-6 justify-content-lg-start">
      <a href="#" class="rounded-2 bg-body px-3 py-2 fs-sm fw-semibold text-body shadow-sm">Mulai Sekarang</a>
      <a href="#" class="text-sm/6 fw-semibold text-white">Pelajari Selengkapnya <span aria-hidden="true">→</span></a>
    </div>
  </div>
  <div class="position-relative mt-3 h-80 mt-lg-5">
    <img width="1824" height="1080" src="https://tailwindcss.com/plus-assets/img/component-images/dark-project-app-screenshot.png" alt="App screenshot" class="position-absolute top-0 start-0 w-228 max-w-none rounded-2 bg-body" />
  </div>
</div>
{{--  --}}
<div class="bg-body py-3 py-sm-5">
  <div class="mx-auto max-w-7xl px-3 px-lg-5">
    <h2 class="text-center fs-3 fw-semibold text-body">Pelanggan Kami</h2>
    <div class="mx-auto mt-3 d-grid max-w-lg bs-cols-4 align-items-center gap-x-8 gap-y-10 max-w-xl bs-sm-cols-6 gap-x-10 mx-lg-0 max-w-none bs-lg-cols-5">
      <img width="158" height="48" src="{{ asset('images/customer/ICL _ LOGO.png') }}" alt="Customer 1" class="bs-col-span-2 max-h-12 w-100 object-contain bs-lg-col-span-1" />
      <img width="158" height="48" src="{{ asset('images/customer/ASSA _ LOGO WITH TEXT.png') }}" alt="Customer 2" class="bs-col-span-2 max-h-16 w-100 object-contain bs-lg-col-span-1" />
      <img width="158" height="48" src="{{ asset('images/customer/Sinarmas _ Logo.png') }}" alt="Customer 3" class="bs-col-span-2 max-h-12 w-100 object-contain bs-lg-col-span-1" />
      <img width="158" height="48" src="{{ asset('images/customer/ASSA _ LOGO WITH TEXT.png') }}" alt="Customer 2" class="bs-col-span-2 max-h-16 w-100 object-contain bs-lg-col-span-1" />
      <img width="158" height="48" src="{{ asset('images/customer/ICL _ LOGO.png') }}" alt="Customer 5" class="bs-col-span-2 max-h-12 w-100 object-contain bs-lg-col-span-1" />
    </div>
  </div>
</div>
{{--  --}}
@endsection
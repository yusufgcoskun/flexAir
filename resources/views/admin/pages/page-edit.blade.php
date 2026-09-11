{{-- resources/views/admin/pages/page-edit.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Edit Page: ' . $page->title)

@section('content')
<div class="p-6 max-w-5xl mx-auto">

    {{-- Top Bar --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="/admin/pages" class="p-2 rounded-xl hover:bg-gray-100 text-gray-500 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800">{{ $page->title }}</h1>
                <p class="text-sm text-gray-400">
                    <code class="bg-gray-100 px-1.5 py-0.5 rounded text-blue-700">{{ $page->slug }}</code>
                    &nbsp;·&nbsp;
                    <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">{{ $page->template }}</span>
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" onclick="previewPage()"
                class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Preview
            </button>
            <button onclick="savePage()"
                class="flex items-center gap-2 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Save
            </button>
        </div>
    </div>

    {{-- Notification --}}
    <div id="alertBox" class="hidden mb-4 px-4 py-3 rounded-xl text-sm font-semibold"></div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT --}}
        <div class="lg:col-span-2 space-y-6">

            @if($page->template === 'home')


            {{-- Slides --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Hero Slides
                    <span class="text-xs font-normal text-gray-400 ml-1">— Each slide is independent</span>
                </h2>
                <div id="slides_list" class="space-y-4 mb-3">
                    @foreach($page->data['slides'] ?? [] as $si => $slide)
                    <div class="slide-row border border-gray-100 rounded-xl bg-gray-50 overflow-hidden">
                        <div class="flex items-center gap-3 px-4 py-2.5 bg-gray-100 border-b border-gray-200">
                            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                            <span class="text-xs font-bold text-gray-500 flex-1">Slide {{ $si + 1 }}</span>
                            <button type="button" onclick="toggleSlide(this)" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-4 h-4 slide-chevron transition-transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <button type="button" onclick="this.closest('.slide-row').remove(); renumberSlides()" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div class="slide-body p-4 space-y-3">
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="field-label capitalize">Subtitle</label>
                                    <input type="text" class="field-input slide-subtitle" value="{{ $slide['subtitle'] ?? '' }}" placeholder="Clean Air Solutions"></div>
                                <div><label class="field-label capitalize">Title</label>
                                    <input type="text" class="field-input slide-title" value="{{ $slide['title'] ?? '' }}" placeholder="FlexAir Technology"></div>
                            </div>
                            <div><label class="field-label capitalize">Description</label>
                                <textarea class="field-input slide-description" rows="10" placeholder="Description...">{{ $slide['description'] ?? '' }}</textarea></div>
                            <div>
                                <label class="field-label capitalize">Background Image <span class="text-gray-400 font-normal normal-case">(empty = blue gradient)</span></label>
                                <div class="bullet-row flex items-center gap-2">
                                    @php
                                        $desktopUrl = '';
                                        $mobileUrl = '';
                                        
                                        // Veritabanından gelen image bilgisini güvenli bir şekilde ayıklıyoruz
                                        if (!empty($slide['image'])) {
                                            if (is_array($slide['image'])) {
                                                foreach ($slide['image'] as $imgStr) {
                                                    if (str_starts_with($imgStr, 'desktop:')) {
                                                        $desktopUrl = str_replace('desktop:', '', $imgStr);
                                                    } elseif (str_starts_with($imgStr, 'mobile:')) {
                                                        $mobileUrl = str_replace('mobile:', '', $imgStr);
                                                    }
                                                }
                                            } else {
                                                // Eğer eski verilerden kalma düz string ise doğrudan desktop kabul et
                                                $desktopUrl = $slide['image'];
                                            }
                                        }
                                    @endphp

                                    @if(!empty($desktopUrl))
                                        <img src="{{ $desktopUrl }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                                    @endif
                                    
                                    <input type="text" 
                                        class="field-input slide-image image-url-input" 
                                        value="{{ $desktopUrl }}" 
                                        data-desktop="{{ $desktopUrl }}" 
                                        data-mobile="{{ $mobileUrl }}" 
                                        placeholder="storage/uploads/...">
                                        
                                    <button type="button" onclick="openMediaPicker(this.previousElementSibling, true)" class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-sm transition">📁 Upload</button>
                                    <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                </div>
                            </div>
                            <div>
                                <label class="field-label capitalize">Buttons <span class="text-gray-400 font-normal normal-case">(can be left empty)</span></label>
                                <div class="slide-buttons-list space-y-2 mb-2">
                                    @foreach($slide['buttons'] ?? [] as $btn)
                                    <div class="bullet-row flex items-center gap-2">
                                        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                        <input type="text" class="field-input slide-btn-text" value="{{ $btn['text'] ?? '' }}" placeholder="Button Text">
                                        <input type="text" class="field-input slide-btn-url w-36" value="{{ $btn['url'] ?? '' }}" placeholder="/features">
                                        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addSlideButton(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Button</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addSlide()" class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Slide</button>
            </div>

            {{-- Features --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full"></span> Features Section
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="field-label capitalize">Section Title</label>
                        <input id="features_heading" type="text" value="{{ $page->data['features_section']['heading'] ?? '' }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label capitalize">Section Subtitle</label>
                        <textarea id="features_subtext" rows="10" class="field-input">{{ $page->data['features_section']['subtext'] ?? '' }}</textarea>
                    </div>

                    {{-- Features Bullets --}}
                    <div>
                        <label class="field-label capitalize">Feature Items <span class="text-gray-400 font-normal">(Title + Description)</span></label>
                        <div id="features_bullets_list" class="space-y-2 mb-2">
                            @foreach($page->data['features_section']['bullets'] ?? [] as $b)
                            <div class="bullet-row flex items-start gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0 mt-2">⠿</span>
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <div class="flex-1 grid grid-cols-2 gap-2">
                                    <input type="text" class="field-input bullet-title" value="{{ $b['title'] ?? '' }}" placeholder="Title">
                                    <input type="text" class="field-input bullet-text" value="{{ $b['text'] ?? '' }}" placeholder="Description">
                                </div>
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0 mt-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addFeatureBullet()"
                            class="add-btn w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Item
                        </button>
                    </div>
                </div>
            </div>

            {{-- Feature Cards --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-400 rounded-full"></span> Feature Cards
                </h2>
                <div id="feature_cards_list" class="space-y-4 mb-3">
                    @foreach($page->data['features_section']['cards'] ?? [] as $ci => $card)
                    <div class="card-row border border-gray-100 rounded-xl p-4 space-y-3 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Card {{ $ci + 1 }}</span>
                            </div>
                            <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div>
                            <label class="field-label capitalize">Title</label>
                            <input type="text" class="field-input card-title" value="{{ $card['title'] ?? '' }}" placeholder="Professional-Grade Purification">
                        </div>
                        <div>
                            <label class="field-label capitalize">Description</label>
                            <textarea class="field-input card-text" rows="10" placeholder="Card description...">{{ $card['text'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="field-label capitalize">Icon</label>
                            <div class="icon-picker-grid" data-selected="{{ $card['icon'] ?? 'shield' }}">
                            </div>
                            <input type="hidden" class="card-icon" value="{{ $card['icon'] ?? 'shield' }}">
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addCard()"
                    class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                    + Add Card
                </button>
            </div>

            {{-- Target Audience --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-900 rounded-full"></span> Target Audience Section
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="field-label capitalize">Section Title</label>
                        <input id="target_heading" type="text" value="{{ $page->data['target_section']['heading'] ?? '' }}"
                            placeholder="Our target audience are:" class="field-input">
                    </div>
                    <div>
                        <label class="field-label capitalize">Target Cards
                            <span class="text-gray-400 font-normal normal-case ml-1">— Emoji + Title</span>
                        </label>
                        <div id="target_cards_list" class="space-y-2 mb-2">
                            @foreach($page->data['target_section']['targets'] ?? [] as $t)
                            <div class="bullet-row flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                <button type="button"
                                    class="emoji-trigger flex-shrink-0 w-12 h-10 rounded-lg border border-gray-200 bg-white text-2xl hover:border-blue-400 transition flex items-center justify-center"
                                    onclick="openEmojiPicker(this)">{{ $t['emoji'] ?? '❓' }}</button>
                                <input type="hidden" class="target-emoji" value="{{ $t['emoji'] ?? '' }}">
                                <input type="text" class="field-input target-title" value="{{ $t['title'] ?? '' }}" placeholder="Hospitals & Clinics">
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addTargetCard()"
                            class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Target
                        </button>
                    </div>
                </div>
            </div>

            {{-- Who We Are --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> Who We Are Section
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="field-label capitalize">Title</label>
                        <input id="about_heading" type="text" value="{{ $page->data['about_section']['heading'] ?? '' }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label capitalize">Text</label>
                        <textarea id="about_text" rows="4" class="field-input">{{ $page->data['about_section']['text'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="field-label capitalize">Image URL</label>
                         <div class="bullet-row flex items-center gap-2">
                            @if($page->data['about_section']['image'] ?? '')<img src="{{ $page->data['about_section']['image'] }}" id="about_image_preview" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                            <input id="about_image" type="text" value="{{ $page->data['about_section']['image'] ?? '' }}" class="field-input">
                            <button type="button" onclick="openMediaPicker(document.getElementById('about_image'))"
                                class="flex-shrink-0 px-3 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition" title="Select from Media">📁</button>
                             <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                       
                    </div>
                </div>
            </div>

            @elseif($page->template === 'about')

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> What is FlexAir
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Title</label>
                        <input id="hero_heading" type="text" value="{{ $page->data['hero']['heading'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Text</label>
                        <textarea id="hero_text" rows="4" class="field-input">{{ $page->data['hero']['text'] ?? '' }}</textarea></div>
                    <div>
                        <label class="field-label capitalize">Image URL</label>
                        <div class="bullet-row flex items-center gap-2">
                            @if(!empty($page->data['hero']['image']) ? 'hidden' : '')<img src="{{ $page->data['hero']['image'] ?? '' }}" id="hero_image_preview" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                            <input id="hero_image" type="text" value="{{ $page->data['hero']['image'] ?? '' }}" class="field-input">
                            <button type="button" onclick="openMediaPicker(document.getElementById('hero_image'))"
                                class="flex-shrink-0 px-3 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition" title="Select from Media">📁</button>
                             <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-800 rounded-full"></span> Mission
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Title</label>
                        <input id="mission_heading" type="text" value="{{ $page->data['mission']['heading'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Quote Text</label>
                        <textarea id="mission_quote" rows="10" class="field-input">{{ $page->data['mission']['quote'] ?? '' }}</textarea></div>
                    <div><label class="field-label capitalize">Subtitle</label>
                        <textarea id="mission_text" rows="10" class="field-input">{{ $page->data['mission']['text'] ?? '' }}</textarea></div>
                    <div>
                        <label class="field-label capitalize">Target List</label>
                        <div id="mission_targets_list" class="space-y-2 mb-2">
                            @foreach($page->data['mission']['targets'] ?? [] as $target)
                            <div class="bullet-row flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <input type="text" class="field-input bullet-input" value="{{ $target }}" placeholder="homes, workplaces...">
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addBullet('mission_targets_list')"
                            class="add-btn w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Target
                        </button>
                    </div>
                </div>
                <div class="space-y-4 mt-4">
                    <label class="field-label capitalize">Images</label>
                    <div id="about_images_list" class="space-y-2 mb-2">
                        @foreach($page->data['about_images'] ?? [] as $img)
                        <div class="bullet-row flex items-center gap-2">
                            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                            <img src="{{ $img }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                            <input type="text" class="field-input image-url-input" value="{{ $img }}" placeholder="storage/uploads/...">
                            <button type="button" onclick="openMediaPicker(this.previousElementSibling)" 
                                class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                            <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addSectionImageRow(this)" 
                        class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                        + Add Image
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> Team
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Section Title</label>
                        <input id="team_heading" type="text" value="{{ $page->data['team']['heading'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Section Subtitle</label>
                        <textarea id="team_subtext" rows="10" class="field-input">{{ $page->data['team']['subtext'] ?? '' }}</textarea></div>
                    <div class="border-t pt-4 space-y-3">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Team Member</p>
                        <div><label class="field-label capitalize">Full Name</label>
                            <input id="member_name" type="text" value="{{ $page->data['team']['member']['name'] ?? '' }}" class="field-input"></div>
                        <div><label class="field-label capitalize">Title</label>
                            <input id="member_title" type="text" value="{{ $page->data['team']['member']['title'] ?? '' }}" class="field-input"></div>
                        <div><label class="field-label capitalize">Biography</label>
                            <textarea id="member_bio" rows="10" class="field-input">{{ $page->data['team']['member']['bio'] ?? '' }}</textarea></div>
                        <div><label class="field-label capitalize">Photo URL</label>
                            <div class="bullet-row flex items-center gap-2">
                                @if(!empty($page->data['team']['member']['photo']))<img src="{{ $page->data['team']['member']['photo'] }}" id="member_photo_preview" class="w-10 h-10 rounded-full object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                                <input id="member_photo" type="text" value="{{ $page->data['team']['member']['photo'] ?? '' }}" class="field-input">
                                <button type="button" onclick="openMediaPicker(document.getElementById('member_photo'))"
                                    class="flex-shrink-0 px-3 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition" title="Select from Media">
                                    📁
                                </button>
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @elseif($page->template === 'features')

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Hero
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Main Title</label>
                        <input id="hero_title" type="text" value="{{ $page->data['hero']['title'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Subtitle</label>
                        <input id="hero_subtitle" type="text" value="{{ $page->data['hero']['subtitle'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Description</label>
                        <textarea id="hero_description" rows="4" class="field-input">{{ $page->data['hero']['description'] ?? '' }}</textarea></div>
                    <div>
                        <label class="field-label capitalize">Bullet List</label>
                        <div id="features_hero_bullets_list" class="space-y-2 mb-2">
                            @foreach($page->data['hero']['bullets'] ?? [] as $bullet)
                            <div class="bullet-row flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <input type="text" class="field-input bullet-input" value="{{ $bullet }}" placeholder="Item text">
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addBullet('features_hero_bullets_list')"
                            class="add-btn w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Item
                        </button>
                    </div>

                    {{-- Hero Images --}}
                    <div>
                        <label class="field-label capitalize">Hero Images <span class="text-gray-400 font-normal normal-case ml-1">— Right 2×2 grid</span></label>
                        <div id="features_images_list" class="space-y-2 mb-2">
                            @foreach($page->data['hero']['images'] ?? [] as $img)
                            <div class="bullet-row flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                <img src="{{ $img }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                                <input type="text" class="field-input image-url-input" value="{{ $img }}" placeholder="storage/uploads/...">
                                <button type="button" onclick="openMediaPicker(this.previousElementSibling)"
                                    class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition" title="Select from Media">📁</button>
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addImageRow('features_images_list')"
                            class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Image
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full"></span> 6-Step Process
                </h2>
                <div id="process_steps_list" class="space-y-2 mb-3">
                    @foreach($page->data['process_steps'] ?? [] as $si => $step)
                    <div class="bullet-row flex items-start gap-2">
                        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0 mt-2">⠿</span>
                        <span class="text-xs font-black text-blue-300 w-6 mt-2 flex-shrink-0">{{ str_pad($si+1,2,'0',STR_PAD_LEFT) }}</span>
                        <div class="flex-1 grid grid-cols-2 gap-2">
                            <input type="text" class="field-input step-title" value="{{ $step['title'] ?? '' }}" placeholder="Title">
                            <input type="text" class="field-input step-text" value="{{ $step['text'] ?? '' }}" placeholder="Description">
                        </div>
                        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0 mt-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addProcessStep()"
                    class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                    + Add Step
                </button>
            </div>
            {{-- gallery --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full"></span> Gallery
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="field-label capitalize">Title</label>
                        <input type="text" id="gallery_title" class="field-input" 
                            value="{{ $page->data['gallery']['title'] ?? '' }}" 
                            placeholder="Gallery title">
                    </div>
                    <div>
                        <label class="field-label capitalize">Images</label>
                        <div id="features_gallery_list" class="space-y-2 mb-2">
                            @foreach($page->data['gallery']['items'] ?? [] as $img)
                            <div class="bullet-row flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                <img src="{{ $img }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                                <input type="text" class="field-input image-url-input" value="{{ $img }}" placeholder="storage/uploads/...">
                                <button type="button" onclick="openMediaPicker(this.previousElementSibling)" 
                                    class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                                <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addSectionImageRow(this)" 
                            class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                            + Add Image
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> Advantages
                </h2>
                <div id="advantages_list" class="space-y-2 mb-2">
                    @foreach($page->data['advantages'] ?? [] as $adv)
                    <div class="bullet-row flex items-center gap-2">
                        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <input type="text" class="field-input bullet-input" value="{{ $adv }}" placeholder="Advantage item">
                        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addBullet('advantages_list')"
                    class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                    + Add Advantage
                </button>
            </div>

            @elseif($page->template === 'applications')

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Hero
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Title</label>
                        <input id="hero_title" type="text" value="{{ $page->data['hero']['title'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Description</label>
                        <textarea id="hero_text" rows="10" class="field-input">{{ $page->data['hero']['text'] ?? '' }}</textarea></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-cyan-500 rounded-full"></span> Application Areas
                </h2>
                <div id="app_cards_list" class="space-y-4 mb-3">
                    @foreach($page->data['applications'] ?? [] as $app)
                    <div class="card-row border border-gray-100 rounded-xl p-4 space-y-3 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Area</span>
                            </div>
                            <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div><label class="field-label capitalize">Title</label>
                            <input type="text" class="field-input app-title" value="{{ $app['title'] ?? '' }}" placeholder="Hospitals"></div>
                        <div><label class="field-label capitalize">Description</label>
                            <textarea class="field-input app-text" rows="10" placeholder="Description...">{{ $app['text'] ?? '' }}</textarea></div>
                        <div><label class="field-label capitalize">Image URL</label>
                            <div class="bullet-row flex items-center gap-2">
                                @if(!empty($app['image']))<img src="{{ $app['image'] ?? '' }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                                <input type="text" class="field-input app-image" value="{{ $app['image'] ?? '' }}" placeholder="src/media/hospital.png">
                                <button type="button" onclick="openMediaPicker(this.previousElementSibling)"
                                    class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition" title="Select from Media">
                                    📁
                                </button>
                                <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addAppCard()"
                    class="w-full py-2 rounded-xl border-2 border-dashed border-gray-200 text-sm text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">
                    + Add Area
                </button>
            </div>

            @elseif($page->template === 'contact')

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Hero
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Title</label>
                        <input id="hero_title" type="text" value="{{ $page->data['hero']['title'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Subtitle</label>
                        <textarea id="hero_text" rows="10" class="field-input">{{ $page->data['hero']['text'] ?? '' }}</textarea></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span> Contact Information
                </h2>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Address</label>
                        <textarea id="contact_address" rows="10" class="field-input">{{ $page->data['contact']['address'] ?? '' }}</textarea></div>
                    <div><label class="field-label capitalize">Phone</label>
                        <input id="contact_phone" type="text" value="{{ $page->data['contact']['phone'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Email</label>
                        <input id="contact_email" type="email" value="{{ $page->data['contact']['email'] ?? '' }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Google Maps Embed URL</label>
                        <textarea id="contact_map" rows="10" class="field-input font-mono text-xs">{{ $page->data['contact']['map_embed'] ?? '' }}</textarea></div>
                </div>
            </div>

            @else
            {{-- ══════════════════════════════════════════
                 DEFAULT TEMPLATE — Section Builder
                 ══════════════════════════════════════════ --}}
            @php
                $sections = $page->data['sections'] ?? [];
                $sectionTypes = [
                    'hero'    => ['label' => 'Hero',          'color' => 'bg-blue-500',   'desc' => 'Title, description, image, button'],
                    'bullets' => ['label' => 'Bullet List',   'color' => 'bg-cyan-500',   'desc' => 'Checkmark list'],
                    'cards'   => ['label' => 'Cards',         'color' => 'bg-indigo-500', 'desc' => '2-3 column icon cards'],
                    'images'  => ['label' => 'Gallery',       'color' => 'bg-green-500',  'desc' => 'Image grid'],
                    'text'    => ['label' => 'Text Block',    'color' => 'bg-gray-500',   'desc' => 'Free text'],
                    'cta'     => ['label' => 'Call to Action','color' => 'bg-blue-900',   'desc' => 'Blue banner + buttons'],
                    'team'    => ['label' => 'Team',          'color' => 'bg-purple-500', 'desc' => 'Team members'],
                ];
            @endphp

            {{-- Add Section --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h2 class="text-sm font-bold text-gray-700 mb-3">Add Section</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($sectionTypes as $typeKey => $typeMeta)
                    <button type="button" onclick="addSection('{{ $typeKey }}')"
                        class="flex items-center gap-2 px-3 py-2.5 rounded-xl border border-gray-200 hover:border-blue-400 hover:bg-blue-50 text-left transition group">
                        <span class="w-2.5 h-2.5 rounded-full {{ $typeMeta['color'] }} flex-shrink-0"></span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-gray-700 group-hover:text-blue-700 truncate">{{ $typeMeta['label'] }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $typeMeta['desc'] }}</p>
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Current Sections --}}
            <div id="default_sections_list" class="space-y-4">
                @foreach($sections as $si => $section)
                @php $d = $section['data'] ?? []; $type = $section['type']; $enabled = $section['enabled'] ?? true; @endphp
                <div class="section-block border border-gray-100 rounded-2xl bg-white shadow-sm overflow-hidden" data-type="{{ $type }}">
                    {{-- Header --}}
                    <div class="flex items-center gap-3 px-5 py-3 bg-gray-50 border-b border-gray-100">
                        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                        @php $meta = $sectionTypes[$type] ?? ['label' => ucfirst($type), 'color' => 'bg-gray-400']; @endphp
                        <span class="w-2 h-2 rounded-full {{ $meta['color'] }}"></span>
                        <span class="text-sm font-bold text-gray-700 flex-1">{{ $meta['label'] }}</span>
                        <button type="button" onclick="toggleSectionEnabled(this)"
                            class="section-toggle relative inline-flex items-center w-9 h-5 rounded-full transition-colors {{ $enabled ? 'bg-blue-500' : 'bg-gray-300' }}">
                            <span class="absolute w-4 h-4 bg-white rounded-full shadow transition-transform {{ $enabled ? 'translate-x-4' : 'translate-x-0.5' }}"></span>
                            <input type="hidden" class="section-enabled" value="{{ $enabled ? '1' : '0' }}">
                        </button>
                        <button type="button" onclick="collapseSection(this)" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4 section-chevron transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <button type="button" onclick="this.closest('.section-block').remove()" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    {{-- Body --}}
                    <div class="section-body p-5 space-y-4">
                        @if($type === 'hero')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-hero-title" value="{{ $d['title'] ?? '' }}" placeholder="Title"></div>
                            <div><label class="field-label capitalize">Subtitle</label><input type="text" class="field-input sec-hero-subtitle" value="{{ $d['subtitle'] ?? '' }}" placeholder="Subtitle"></div>
                            <div><label class="field-label capitalize">Description</label><textarea class="field-input sec-hero-description" rows="10" placeholder="Description...">{{ $d['description'] ?? '' }}</textarea></div>
                            <div><label class="field-label capitalize">Image <span class="text-gray-400 font-normal normal-case">(optional)</span></label>
                                <div class="bullet-row flex items-center gap-2">
                                    @if(!empty($d['image']))<img src="{{ $d['image'] }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                                    <input type="text" class="field-input sec-hero-image image-url-input" value="{{ $d['image'] ?? '' }}" placeholder="storage/uploads/...">
                                    <button type="button" onclick="openMediaPicker(this.previousElementSibling, true)" class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-sm transition">📁 Upload</button>
                                    <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div><label class="field-label capitalize">Bullet List</label>
                                <div class="sec-bullets-list space-y-2 mb-2">
                                    @foreach($d['bullets'] ?? [] as $b)
                                    <div class="bullet-row flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <input type="text" class="field-input" value="{{ $b }}" placeholder="Item">
                                        <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addSectionBullet(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Item</button>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="field-label capitalize">Button Text</label><input type="text" class="field-input sec-hero-btn-text" value="{{ $d['btn_text'] ?? '' }}" placeholder="More Info"></div>
                                <div><label class="field-label capitalize">Button URL</label><input type="text" class="field-input sec-hero-btn-url" value="{{ $d['btn_url'] ?? '' }}" placeholder="#"></div>
                            </div>
                        @elseif($type === 'bullets')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-bullets-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Title"></div>
                            <div><label class="field-label capitalize">Subtitle</label><input type="text" class="field-input sec-bullets-subtext" value="{{ $d['subtext'] ?? '' }}" placeholder="Subtitle"></div>
                            <div><label class="field-label capitalize">Items</label>
                                <div class="sec-bullets-list space-y-2 mb-2">
                                    @foreach($d['items'] ?? [] as $item)
                                    <div class="bullet-row flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <input type="text" class="field-input" value="{{ $item }}" placeholder="Item">
                                        <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addSectionBullet(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Item</button>
                            </div>
                        @elseif($type === 'cards')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-cards-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Title"></div>
                            <div><label class="field-label capitalize">Subtitle</label><input type="text" class="field-input sec-cards-subtext" value="{{ $d['subtext'] ?? '' }}" placeholder="Subtitle"></div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" class="sec-cards-dark w-4 h-4 accent-blue-600" {{ ($d['dark'] ?? false) ? 'checked' : '' }}>
                                <label class="text-xs font-semibold text-gray-600">Dark Theme (blue)</label>
                            </div>
                            <div><label class="field-label capitalize">Cards</label>
                                <div class="sec-items-list space-y-3 mb-2">
                                    @foreach($d['items'] ?? [] as $card)
                                    <div class="card-row border border-gray-100 rounded-xl p-3 space-y-2 bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                                            <button type="button" onclick="removeRow(this)" class="text-red-400"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                        </div>
                                        <input type="text" class="field-input sec-card-title" value="{{ $card['title'] ?? '' }}" placeholder="Card Title">
                                        <textarea class="field-input sec-card-text" rows="10" placeholder="Description...">{{ $card['text'] ?? '' }}</textarea>
                                        <div><label class="field-label capitalize">Icon or Image</label>
                                            <div class="space-y-2">
                                                <div class="flex gap-2 mb-2">
                                                    <button type="button" class="card-icon-tab flex-1 px-3 py-2 rounded-lg text-xs font-bold border-2 bg-blue-50 border-blue-400 text-blue-600 transition" onclick="switchCardTab(this, 'icon')">🎯 Icon</button>
                                                    <button type="button" class="card-image-tab flex-1 px-3 py-2 rounded-lg text-xs font-bold border-2 border-gray-200 text-gray-600 hover:border-blue-400 transition" onclick="switchCardTab(this, 'image')">🖼️ Image</button>
                                                </div>
                                                <div class="card-icon-view">
                                                    <div class="icon-picker-grid" data-selected="{{ $card['icon'] ?? '' }}"></div>
                                                    <input type="hidden" class="card-icon" value="{{ $card['icon'] ?? '' }}">
                                                </div>
                                                <div class="card-image-view hidden">
                                                    <div class="bullet-row flex items-center gap-2">
                                                        @if(!empty($card['image']))<img src="{{ $card['image'] }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                                                        <input type="text" class="field-input card-image" placeholder="Image URL" value="{{ $card['image'] ?? '' }}" oninput="if(this.value.trim()) switchCardTab(this.closest('.card-row').querySelector('.card-image-tab'), 'image')">
                                                        <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                                                        <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addSectionCard(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Card</button>
                            </div>
                        @elseif($type === 'images')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-images-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Gallery title"></div>
                            <div><label class="field-label capitalize">Images</label>
                                <div class="sec-items-list space-y-2 mb-2">
                                    @foreach($d['items'] ?? [] as $img)
                                    <div class="bullet-row flex items-center gap-2">
                                        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
                                        <img src="{{ $img }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                                        <input type="text" class="field-input image-url-input" value="{{ $img }}" placeholder="storage/uploads/...">
                                        <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                                        <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addSectionImageRow(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Image</button>
                            </div>
                        @elseif($type === 'text')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-text-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Title (optional)"></div>
                            <div><label class="field-label capitalize">Text</label><textarea class="field-input sec-text-body" rows="6" placeholder="Free text...">{{ $d['body'] ?? '' }}</textarea></div>
                        @elseif($type === 'cta')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-cta-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Take action!"></div>
                            <div><label class="field-label capitalize">Text</label><textarea class="field-input sec-cta-text" rows="10" placeholder="Short description...">{{ $d['text'] ?? '' }}</textarea></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="field-label capitalize">1st Button</label><input type="text" class="field-input sec-cta-btn1-text" value="{{ $d['btn1_text'] ?? '' }}" placeholder="Contact Us"></div>
                                <div><label class="field-label capitalize">URL</label><input type="text" class="field-input sec-cta-btn1-url" value="{{ $d['btn1_url'] ?? '' }}" placeholder="/contact"></div>
                                <div><label class="field-label capitalize">2nd Button</label><input type="text" class="field-input sec-cta-btn2-text" value="{{ $d['btn2_text'] ?? '' }}" placeholder="More"></div>
                                <div><label class="field-label capitalize">URL</label><input type="text" class="field-input sec-cta-btn2-url" value="{{ $d['btn2_url'] ?? '' }}" placeholder="/features"></div>
                            </div>
                        @elseif($type === 'team')
                            <div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-team-heading" value="{{ $d['heading'] ?? '' }}" placeholder="Our Team"></div>
                            <div><label class="field-label capitalize">Subtitle</label><input type="text" class="field-input sec-team-subtext" value="{{ $d['subtext'] ?? '' }}" placeholder=""></div>
                            <div><label class="field-label capitalize">Members</label>
                                <div class="sec-items-list space-y-3 mb-2">
                                    @foreach($d['members'] ?? [] as $member)
                                    <div class="card-row border border-gray-100 rounded-xl p-3 space-y-2 bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                                            <button type="button" onclick="removeRow(this)" class="text-red-400"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                        </div>
                                        <input type="text" class="field-input sec-member-name" value="{{ $member['name'] ?? '' }}" placeholder="Full Name">
                                        <input type="text" class="field-input sec-member-title" value="{{ $member['title'] ?? '' }}" placeholder="Title">
                                        <textarea class="field-input sec-member-bio" rows="10" placeholder="Biography...">{{ $member['bio'] ?? '' }}</textarea>
                                        <div class="bullet-row flex items-center gap-2">
                                            @if(!empty($member['photo']))<img src="{{ $member['photo'] }}" class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">@endif
                                            <input type="text" class="field-input sec-member-photo image-url-input" value="{{ $member['photo'] ?? '' }}" placeholder="Photo URL">
                                            <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                                            <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" onclick="addTeamMember(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Member</button>
                            </div>
                        @endif
                    </div>{{-- /section-body --}}
                </div>{{-- /section-block --}}
                @endforeach
            </div>{{-- /default_sections_list --}}
            @endif

        </div>{{-- /sol --}}

        {{-- RIGHT: Settings --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-4">Page Settings</h3>
                <div class="space-y-4">
                    <div><label class="field-label capitalize">Title</label>
                        <input id="pageTitle" type="text" value="{{ $page->title }}" class="field-input"></div>
                    <div><label class="field-label capitalize">Slug</label>
                        <input id="pageSlug" type="text" value="{{ $page->slug }}" class="field-input font-mono text-sm"></div>
                    <div><label class="field-label capitalize">Template</label>
                        <input type="text" value="{{ $page->template }}" class="field-input bg-gray-50 text-gray-400 cursor-not-allowed" readonly>
                        <p class="text-xs text-gray-400 mt-1">Delete page to change template.</p>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <label class="text-sm font-semibold text-gray-700">Active</label>
                        <button id="activeToggle" onclick="toggleIsActive()" type="button"
                            class="relative inline-flex items-center w-11 h-6 rounded-full transition-colors {{ $page->is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                            <span class="absolute w-5 h-5 bg-white rounded-full shadow transition-transform {{ $page->is_active ? 'translate-x-5' : 'translate-x-1' }}"></span>
                        </button>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-4 mt-2">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Google Search Settings</p>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="field-label capitalize">Page Title</label>
                            <input id="metaTitle" type="text" 
                                value="{{ $page->data['meta']['title'] ?? '' }}" 
                                class="field-input" 
                                placeholder="The title shown in Google search results (50-60 chars)">
                            <p class="text-xs text-gray-400 mt-1">
                                <span id="metaTitleCount">0</span>/60 characters
                            </p>
                        </div>
                        
                        <div>
                            <label class="field-label capitalize">Page Description</label>
                            <textarea id="metaDescription" rows="3" 
                                class="field-input" 
                                placeholder="A short summary shown below the title in Google search (150-160 chars)">{{ $page->data['meta']['description'] ?? '' }}</textarea>
                            <p class="text-xs text-gray-400 mt-1">
                                <span id="metaDescCount">0</span>/160 characters
                            </p>
                        </div>
                        
                        <div>
                            <label class="field-label capitalize">Keywords <span class="font-normal normal-case text-gray-400">(separated by commas)</span></label>
                            <input id="metaKeywords" type="text" 
                                value="{{ $page->data['meta']['keywords'] ?? '' }}" 
                                class="field-input" 
                                placeholder="air purifier, clean air, flexair">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 mt-2">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Social Media Preview</p>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="field-label capitalize">Share Title</label>
                            <input id="ogTitle" type="text"
                                value="{{ $page->data['og']['title'] ?? '' }}"
                                class="field-input"
                                placeholder="Title shown when shared on Facebook, WhatsApp, or X/Twitter">
                        </div>
                        
                        <div>
                            <label class="field-label capitalize">Share Description</label>
                            <textarea id="ogDescription" rows="10"
                                class="field-input"
                                placeholder="Short description shown below the link on social media">{{ $page->data['og']['description'] ?? '' }}</textarea>
                        </div>
                        
                        <div>
                            <label class="field-label capitalize">Share Image <span class="font-normal normal-case text-gray-400">(Recommended size: 1200×630 pixels)</span></label>
                            <div class="flex items-center gap-2 mt-1">
                                @if(!empty($page->data['og']['image']))
                                    <img src="{{ $page->data['og']['image'] }}" 
                                        id="ogImage_preview"
                                        class="w-10 h-10 rounded-lg object-cover border border-gray-200 flex-shrink-0 preview-thumb">
                                @endif
                                <input id="ogImage" type="text"
                                    value="{{ $page->data['og']['image'] ?? '' }}"
                                    class="field-input"
                                    placeholder="Choose an image or paste a URL...">
                                <button type="button"
                                    onclick="openMediaPicker(document.getElementById('ogImage'))"
                                    class="flex-shrink-0 px-3 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition">📁 Choose File</button>
                                <button type="button" onclick="clearImage(this)"
                                    class="text-red-400 hover:text-red-600 flex-shrink-0" title="Remove Image">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button onclick="savePage()" type="button"
                class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow transition text-sm">
                💾 Save Changes
            </button>

            <div class="bg-amber-50 rounded-2xl border border-amber-100 p-4">
                <p class="text-xs text-amber-700 leading-relaxed">
                    <strong>Tip:</strong> Copy image URL from File Manager.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Translate modal --}}
<div id="translationInfoModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 backdrop-blur-sm">
    <div class="w-full max-w-md p-6 bg-white rounded-xl shadow-2xl mx-4 transform transition-all border border-gray-100">
        <div class="flex items-center space-x-3 text-blue-600 mb-4">
            <svg class="w-7 h-7 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5A2.5 2.5 0 0019 9.5V8a2.5 2.5 0 00-2.5-2.5H14"></path>
            </svg>
            <h3 class="text-lg font-bold text-gray-900">Translation Submitted</h3>
        </div>
        
        <p class="text-sm text-gray-600 leading-relaxed">
            Changes saved successfully! An automatic translation process has been initiated for <strong>14 different languages</strong>. Depending on the content size, it may take approximately <strong>1-2 minutes</strong> for all translations to be applied.
        </p>

        <div class="mt-6 flex justify-end">
            <button type="button" id="closeTranslationModalBtn" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                Understood
            </button>
        </div>
    </div>
</div>

{{-- Preview modal --}}
<div id="previewInfoModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 backdrop-blur-sm">
    <div class="w-full max-w-md p-6 bg-white rounded-xl shadow-2xl mx-4 transform transition-all border border-gray-100">
        <div class="flex items-center space-x-3 text-blue-600 mb-4">
            <svg class="w-7 h-7 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5A2.5 2.5 0 0019 9.5V8a2.5 2.5 0 00-2.5-2.5H14"></path>
            </svg>
            <h3 class="text-lg font-bold text-gray-900">Preview Updated</h3>
        </div>
        
        <p class="text-sm text-gray-600 leading-relaxed">
            your changes doesn't affect the live site until you click the "Save Changes" button. You can preview your edits in real-time without impacting the public view.
            <br/>
            Your preview works in Engish by default. 

        </p>

        <div class="mt-6 flex justify-end">
            <button type="button" id="closePreviewModalBtn" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                Understood
            </button>
        </div>
    </div>
</div>

{{-- EMOJI PICKER MODAL --}}
<div id="emojiPickerModal" class="hidden fixed inset-0 z-50 bg-black/10 flex items-center justify-center p-4">
    <div id="emojiPickerBox" class="bg-white rounded-2xl shadow-2xl border border-gray-100 w-80 max-h-96 overflow-y-auto p-4">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Select Emoji</span>
            <button type="button" onclick="closeEmojiPicker()" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
        </div>
        <div id="emojiPickerContent"></div>
    </div>
</div>

{{-- MEDYA PICKER MODAL --}}
<div id="mediaPickerModal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] flex flex-col">

        {{-- Başlık --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
            <div class="flex items-center gap-2 min-w-0">
                <h3 class="text-lg font-bold text-gray-800 flex-shrink-0">Select Media</h3>
                <div id="mediaBreadcrumb" class="flex items-center gap-1 text-sm text-gray-400 min-w-0"></div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <label class="flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold cursor-pointer transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span id="mediaUploadLabelText">Upload</span>
                    <input type="file" id="mediaUploadInput" accept="image/*" class="hidden" onchange="uploadNewMedia(this)">
                </label>
                <button type="button" onclick="closeMediaPicker()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Upload progress --}}
        <div id="mediaUploadProgress" class="hidden px-6 py-2 bg-blue-50 border-b border-blue-100 flex-shrink-0">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4 animate-spin text-blue-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                <span class="text-sm text-blue-700 font-medium">Uploading...</span>
            </div>
        </div>

        {{-- Slide bilgi --}}
        <div id="mediaSlideInfo" class="hidden px-6 py-2 bg-green-50 border-b border-green-100 flex-shrink-0 text-xs text-green-700 font-medium"></div>

        {{-- Arama --}}
        <div class="px-6 py-3 border-b border-gray-100 flex-shrink-0">
            <input type="text" id="mediaSearchInput" placeholder="Dosya ara..." oninput="filterMedia(this.value)"
                class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm outline-none focus:border-blue-400 transition">
        </div>

        {{-- Grid --}}
        <div class="flex-1 overflow-y-auto p-6">
            <div id="mediaLoadingState" class="flex flex-col items-center justify-center py-16 text-gray-400">
                <svg class="w-8 h-8 animate-spin mb-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                <span class="text-sm">Uploading...</span>
            </div>
            <div id="mediaGridItems" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3 hidden"></div>
            <div id="mediaEmptyState" class="hidden text-center py-16 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-sm">No files yet</p>
            </div>
        </div>

        {{-- Sayfalama --}}
        <div id="mediaPagination" class="hidden flex-shrink-0 px-6 py-3 border-t border-gray-100">
            <div class="flex items-center justify-between mb-1">
                <span id="mediaPageInfo" class="text-xs text-gray-400"></span>
            </div>
            <div id="mediaPageButtons" class="flex items-center flex-wrap gap-1.5"></div>
        </div>

    </div>
</div>
</div>

@include('components.alert')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
@push('scripts')
<script>
/* ══════════════════════════════════════════════
   EMOJİ PICKER
   ══════════════════════════════════════════════ */
const EMOJI_CATEGORIES = {
    'Buildings & Places': ['🏥','🏡','🏋️','🏢','🏫','🏪','🏨','🏦','🏛️','🏗️','🏭','🏠','🏬','🏤','🏣','⛪','🕌','🕍','🛕','🏟️','🏪','🏩','🏧','⛽','🛖'],
    'People & Health':    ['👨‍⚕️','👩‍⚕️','🧑‍⚕️','💊','💉','🩺','🩻','🧬','🫀','🫁','🧪','🩹','🏃','🧘','💪','🤸','🧗','🚴','🛌','👶','🧒','👦','👧','🧑','👨','👩','🧓'],
    'Nature & Science':   ['🌿','🌱','🍃','🌍','💧','🌊','🌬️','☁️','⚡','🔬','🔭','🧲','⚗️','🧯','🌡️','🌤️','🌙','☀️','🌈','❄️','🔥','💨','🌊','🌋'],
    'Technology':         ['💻','🖥️','📱','⌚','📡','🔌','💡','🔋','🖨️','⌨️','🖱️','📲','📟','📠','🎛️','🕹️','🤖','🛰️','📺','📷','📸','🎥','🔦','🔧','⚙️','🔩'],
    'Transport':          ['🚗','🚌','🚑','🚒','✈️','🚢','🚂','🚁','🛸','🚀','🛵','🚲','🛺','🚐','🚛','⛵','🏎️','🚓','🚕','🚙','🚜','🏍️'],
    'Food & Objects':     ['🍎','🥗','☕','🍵','🧴','🛒','📦','📋','📊','📈','📉','🗂️','📁','🗃️','🗄️','📌','📎','✂️','🖊️','📝','📏','🔑','🔐','🔒','🛡️'],
    'Symbols & Signs':    ['✅','❌','⭐','🌟','💫','✨','🔴','🟢','🔵','🟡','🟠','🟣','⚪','⚫','♻️','🔁','⏩','▶️','⏺️','🔔','📣','💬','💡','❗','❓','ℹ️','🏷️'],
};

let _emojiTarget = null;

/* clearImage — URL input + preview temizle */
function clearImage(btn) {
    const row = btn.closest('.bullet-row, .flex');
    if (!row) return;
    const input = row.querySelector('input[type="text"]');
    if (input) {
        input.value = '';
        // Inline preview-thumb
        const thumb = row.querySelector('.preview-thumb');
        if (thumb) { thumb.src = ''; thumb.classList.add('hidden'); }
        // ID bazlı preview (about_image_preview gibi)
        if (input.id) {
            const preview = document.getElementById(input.id + '_preview');
            if (preview) { preview.src = ''; preview.classList.add('hidden'); }
        }
    }
}

function openEmojiPicker(triggerBtn) {
    _emojiTarget = triggerBtn;
    const modal = document.getElementById('emojiPickerModal');
    modal.classList.remove('hidden');
    
    // Emoji picker içeriğini oluştur
    buildEmojiPicker();
}

function closeEmojiPicker() {
    document.getElementById('emojiPickerModal').classList.add('hidden');
    _emojiTarget = null;
}

function selectEmoji(emoji) {
    if (!_emojiTarget) return;
    _emojiTarget.textContent = emoji;
    // hidden input'u güncelle
    const row = _emojiTarget.closest('.bullet-row');
    if (row) {
        const hidden = row.querySelector('.target-emoji');
        if (hidden) hidden.value = emoji;
    }
    closeEmojiPicker();
}

function buildEmojiPicker() {
    const content = document.getElementById('emojiPickerContent');
    content.innerHTML = '';
    Object.entries(EMOJI_CATEGORIES).forEach(([cat, emojis]) => {
        const label = document.createElement('p');
        label.className = 'text-xs font-bold text-gray-400 uppercase tracking-wider mt-3 mb-1 px-1';
        label.textContent = cat;
        content.appendChild(label);

        const grid = document.createElement('div');
        grid.className = 'grid grid-cols-8 gap-0.5';
        emojis.forEach(e => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = e;
            btn.className = 'text-2xl p-1.5 rounded hover:bg-blue-50 transition leading-none';
            btn.onclick = () => selectEmoji(e);
            grid.appendChild(btn);
        });
        content.appendChild(grid);
    });
}

/* ══════════════════════════════════════════════
   MEDYA PICKER — Klasör + Sayfalama
   ══════════════════════════════════════════════ */
let _mediaTarget        = null;
let _allMediaFiles      = [];
let _mediaPickerIsSlide = false;
let _mediaCurrentFolder = null;  // null = kök, 'slides' = slides klasörü
let _mediaPage          = 1;
let _mediaFilteredFiles = [];
const MEDIA_PER_PAGE    = 20;

function openMediaPicker(targetInput, slideMode = false) {
    _mediaTarget        = targetInput;
    _mediaPickerIsSlide = slideMode;
    _mediaCurrentFolder = null;
    _mediaPage          = 1;

    const labelText = document.getElementById('mediaUploadLabelText');
    if (labelText) labelText.textContent = slideMode ? 'Slide Yükle (1920×600)' : 'Upload';

    const info = document.getElementById('mediaSlideInfo');
    if (info) info.classList.add('hidden');

    document.getElementById('mediaPickerModal').classList.remove('hidden');
    document.getElementById('mediaSearchInput').value = '';
    loadMediaFiles();
}

function closeMediaPicker() {
    document.getElementById('mediaPickerModal').classList.add('hidden');
    _mediaTarget = null;
}

async function loadMediaFiles() {
    const loading = document.getElementById('mediaLoadingState');
    const grid    = document.getElementById('mediaGridItems');
    const empty   = document.getElementById('mediaEmptyState');
    const pagination = document.getElementById('mediaPagination');

    loading.classList.remove('hidden');
    grid.classList.add('hidden');
    empty.classList.add('hidden');
    pagination.classList.add('hidden');

    try {
        const res = await fetch('/api/files', {
            headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
        });
        _allMediaFiles = await res.json();
        renderMediaView();
    } catch (e) {
        loading.classList.add('hidden');
        empty.classList.remove('hidden');
    }
}

// Klasör yapısını çıkar: path'den ilk dizin parçası
function getFolder(file) {
    // path örn: "uploads/slides/06.2026/s1.webp"  → "slides"
    // path örn: "uploads/06.2026/img.webp"         → null (kök)
    const parts = (file.path || '').replace(/^uploads\//, '').split('/');
    if (parts.length >= 2 && parts[0] !== parts[parts.length - 1]) {
        if (!/^\d{2}\.\d{4}$/.test(parts[0])) return parts[0];
    }
    return null;
}

// Mobile versiyonları listede gösterme
function isMobileVariant(file) {
    return (file.file_name || '').includes('-mobile');
}

function renderMediaView() {
    updateBreadcrumb();

    if (_mediaCurrentFolder === null) {
        // Kök görünüm: klasörleri + kök dosyaları göster
        renderRootView();
    } else {
        // Klasör içi görünüm — mobile versiyonları hariç
        const folderFiles = _allMediaFiles.filter(f =>
            getFolder(f) === _mediaCurrentFolder && !isMobileVariant(f)
        );
        _mediaFilteredFiles = folderFiles;
        renderPagedGrid();
    }
}

function renderRootView() {
    const loading = document.getElementById('mediaLoadingState');
    const grid    = document.getElementById('mediaGridItems');
    const empty   = document.getElementById('mediaEmptyState');
    const pagination = document.getElementById('mediaPagination');

    loading.classList.add('hidden');

    // Klasörleri bul
    const folders = {};
    const rootFiles = [];

    _allMediaFiles.forEach(f => {
        if (isMobileVariant(f)) return;
        const folder = getFolder(f);
        if (folder) {
            if (!folders[folder]) folders[folder] = 0;
            folders[folder]++;
        } else {
            rootFiles.push(f);
        }
    });

    const folderNames   = Object.keys(folders);
    const searchQuery   = document.getElementById('mediaSearchInput').value.toLowerCase().trim();
    const filteredRoot  = searchQuery
        ? rootFiles.filter(f => f.file_name.toLowerCase().includes(searchQuery))
        : rootFiles;

    // Tüm öğeleri birleştir (klasörler + dosyalar)
    const allItems = [
        ...folderNames.map(name => ({ type: 'folder', name, count: folders[name] })),
        ...filteredRoot.map(f => ({ type: 'file', data: f }))
    ];

    if (allItems.length === 0) {
        empty.classList.remove('hidden');
        grid.classList.add('hidden');
        pagination.classList.add('hidden');
        return;
    }

    // Sayfalama hesapla
    const totalPages = Math.ceil(allItems.length / MEDIA_PER_PAGE);
    _mediaPage = Math.min(Math.max(_mediaPage, 1), totalPages);

    const start = (_mediaPage - 1) * MEDIA_PER_PAGE;
    const paged = allItems.slice(start, start + MEDIA_PER_PAGE);

    empty.classList.add('hidden');
    grid.classList.remove('hidden');

    // Sayfadaki öğeleri render et
    const html = paged.map(item => {
        if (item.type === 'folder') {
            return `
                <div class="group cursor-pointer rounded-xl border-2 border-gray-200 hover:border-blue-500 transition aspect-square bg-blue-50 flex flex-col items-center justify-center gap-2 p-3"
                     onclick="openFolder('${item.name}')">
                    <svg class="w-10 h-10 text-blue-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    </svg>
                    <span class="text-xs font-bold text-blue-700 text-center truncate w-full px-1">${item.name}</span>
                    <span class="text-xs text-gray-400">${item.count} dosya</span>
                </div>
            `;
        } else {
            return fileCardHTML(item.data);
        }
    }).join('');

    grid.innerHTML = html;

    // Sayfalama butonlarını göster
    if (totalPages > 1) {
        pagination.classList.remove('hidden');
        document.getElementById('mediaPageInfo').textContent =
            `${start + 1}–${Math.min(start + MEDIA_PER_PAGE, allItems.length)} / ${allItems.length} öğe`;

        const btnsEl = document.getElementById('mediaPageButtons');
        btnsEl.innerHTML = '';

        // Önceki
        const prev = document.createElement('button');
        prev.type = 'button';
        prev.textContent = '←';
        prev.disabled = _mediaPage <= 1;
        prev.className = 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-500 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        prev.onclick = () => { _mediaPage--; renderRootView(); };
        btnsEl.appendChild(prev);

        // Sayfa numaraları
        const pages = buildPageNumbers(_mediaPage, totalPages);
        pages.forEach(p => {
            if (p === '...') {
                const span = document.createElement('span');
                span.className = 'w-8 h-8 flex items-center justify-center text-gray-400 text-sm';
                span.textContent = '…';
                btnsEl.appendChild(span);
            } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = p;
                btn.className = p === _mediaPage
                    ? 'w-8 h-8 rounded-full text-sm font-bold bg-blue-600 text-white border border-blue-600'
                    : 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition';
                btn.onclick = () => { _mediaPage = p; renderRootView(); };
                btnsEl.appendChild(btn);
            }
        });

        // Sonraki
        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = '→';
        next.disabled = _mediaPage >= totalPages;
        next.className = 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-500 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        next.onclick = () => { _mediaPage++; renderRootView(); };
        btnsEl.appendChild(next);
    } else {
        pagination.classList.add('hidden');
    }
}

function openFolder(name) {
    _mediaCurrentFolder = name;
    _mediaPage          = 1;
    document.getElementById('mediaSearchInput').value = '';
    // Klasör dosyalarını yükle - mobile versiyonları hariç
    const folderFiles = _allMediaFiles.filter(f => getFolder(f) === name && !isMobileVariant(f));
    _mediaFilteredFiles = folderFiles;
    renderMediaView();
}

function goToRoot() {
    _mediaCurrentFolder = null;
    _mediaPage          = 1;
    document.getElementById('mediaSearchInput').value = '';
    renderMediaView();
}

function updateBreadcrumb() {
    const bc = document.getElementById('mediaBreadcrumb');
    if (!bc) return;
    if (_mediaCurrentFolder === null) {
        bc.innerHTML = '';
    } else {
        bc.innerHTML = `
            <span class="text-gray-300 mx-1">/</span>
            <button type="button" onclick="goToRoot()" class="hover:text-blue-500 transition truncate max-w-[80px]">Tüm Dosyalar</button>
            <span class="text-gray-300 mx-1">/</span>
            <span class="font-semibold text-gray-600 truncate max-w-[100px]">${_mediaCurrentFolder}</span>
        `;
    }
}

function renderPagedGrid() {
    const loading    = document.getElementById('mediaLoadingState');
    const grid       = document.getElementById('mediaGridItems');
    const empty      = document.getElementById('mediaEmptyState');
    const pagination = document.getElementById('mediaPagination');

    loading.classList.add('hidden');

    if (_mediaFilteredFiles.length === 0) {
        empty.classList.remove('hidden');
        grid.classList.add('hidden');
        pagination.classList.add('hidden');
        return;
    }

    const totalPages = Math.ceil(_mediaFilteredFiles.length / MEDIA_PER_PAGE);
    _mediaPage = Math.min(Math.max(_mediaPage, 1), totalPages);

    const start = (_mediaPage - 1) * MEDIA_PER_PAGE;
    const paged = _mediaFilteredFiles.slice(start, start + MEDIA_PER_PAGE);

    empty.classList.add('hidden');
    grid.classList.remove('hidden');
    grid.innerHTML = paged.map(f => fileCardHTML(f)).join('');

    // Sayfalama
    if (totalPages > 1) {
        pagination.classList.remove('hidden');
        document.getElementById('mediaPageInfo').textContent =
            `${start + 1}–${Math.min(start + MEDIA_PER_PAGE, _mediaFilteredFiles.length)} / ${_mediaFilteredFiles.length} dosya`;

        // Sayfa numarası butonları
        const btnsEl = document.getElementById('mediaPageButtons');
        btnsEl.innerHTML = '';

        // Önceki
        const prev = document.createElement('button');
        prev.type = 'button';
        prev.textContent = '←';
        prev.disabled = _mediaPage <= 1;
        prev.className = 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-500 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        prev.onclick = () => { _mediaPage--; renderPagedGrid(); };
        btnsEl.appendChild(prev);

        // Sayfa numaraları (max 7 göster, ortada ...)
        const pages = buildPageNumbers(_mediaPage, totalPages);
        pages.forEach(p => {
            if (p === '...') {
                const span = document.createElement('span');
                span.className = 'w-8 h-8 flex items-center justify-center text-gray-400 text-sm';
                span.textContent = '…';
                btnsEl.appendChild(span);
            } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = p;
                btn.className = p === _mediaPage
                    ? 'w-8 h-8 rounded-full text-sm font-bold bg-blue-600 text-white border border-blue-600'
                    : 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition';
                btn.onclick = () => { _mediaPage = p; renderPagedGrid(); };
                btnsEl.appendChild(btn);
            }
        });

        // Sonraki
        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = '→';
        next.disabled = _mediaPage >= totalPages;
        next.className = 'w-8 h-8 rounded-full text-sm border border-gray-200 text-gray-500 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        next.onclick = () => { _mediaPage++; renderPagedGrid(); };
        btnsEl.appendChild(next);

    } else {
        pagination.classList.add('hidden');
    }
}

function buildPageNumbers(current, total) {
    if (total <= 7) return Array.from({length: total}, (_, i) => i + 1);
    const pages = [];
    if (current <= 4) {
        for (let i = 1; i <= 5; i++) pages.push(i);
        pages.push('...');
        pages.push(total);
    } else if (current >= total - 3) {
        pages.push(1);
        pages.push('...');
        for (let i = total - 4; i <= total; i++) pages.push(i);
    } else {
        pages.push(1);
        pages.push('...');
        for (let i = current - 1; i <= current + 1; i++) pages.push(i);
        pages.push('...');
        pages.push(total);
    }
    return pages;
}

function mediaChangePage(dir) {
    _mediaPage += dir;
    renderPagedGrid();
}

function fileCardHTML(f) {
    const safeUrl  = f.url.replace(/'/g, "\'");
    const safeName = (f.file_name || '').replace(/'/g, "\'");
    return `
        <div class="group relative cursor-pointer rounded-xl overflow-hidden border-2 border-transparent hover:border-blue-500 transition aspect-square bg-gray-100"
             onclick="selectMedia('${safeUrl}', '${safeName}')">
            <img src="${f.url}" alt="${f.file_name}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                 onerror="this.src=''; this.parentElement.querySelector('.fallback-name').style.display='flex'">
            <div class="fallback-name hidden absolute inset-0 items-center justify-center text-gray-300 text-xs p-2 text-center">${f.file_name}</div>
            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors"></div>
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <p class="text-white text-xs truncate">${f.file_name}</p>
            </div>
        </div>`;
}

function filterMedia(query) {
    const q = query.toLowerCase().trim();
    _mediaPage = 1; // Arama yapıldığında sayfa 1'e reset
    if (_mediaCurrentFolder === null) {
        renderRootView();
    } else {
        const folderFiles   = _allMediaFiles.filter(f => getFolder(f) === _mediaCurrentFolder && !isMobileVariant(f));
        _mediaFilteredFiles = q ? folderFiles.filter(f => f.file_name.toLowerCase().includes(q)) : folderFiles;
        renderPagedGrid();
    }
}

function selectMedia(url, name) {
    if (!_mediaTarget) {
        console.log('❌ _mediaTarget NULL - Media picker targetını ayarla!');
        return;
    }

    console.log('✅ selectMedia çağrıldı:', { url, target: _mediaTarget.className });
    
    // Input'a URL yaz
    _mediaTarget.value = url;
    console.log('📝 Input value set:', _mediaTarget.value);

    // Card image input ise image tab'ını aç
    if (_mediaTarget.classList.contains('card-image')) {
        const cardRow = _mediaTarget.closest('.card-row');
        console.log('🖼️ Card image detected, switching tab...');
        if (cardRow) switchCardTab(cardRow.querySelector('.card-image-tab'), 'image');
    }

    // Önizleme güncelle — satır içi preview_thumb varsa
    const row = _mediaTarget.closest('.bullet-row, .card-image-view');
    if (row) {
        const thumb = row.querySelector('.preview-thumb');
        if (thumb) { 
            thumb.src = url; 
            thumb.classList.remove('hidden');
            console.log('🖼️ Thumbnail updated');
        }
    }

    // ID'ye göre preview image güncelle (about_image_preview, hero_image_preview gibi)
    const inputId = _mediaTarget.id;
    if (inputId) {
        const preview = document.getElementById(inputId + '_preview');
        if (preview) { 
            preview.src = url; 
            preview.classList.remove('hidden');
            console.log('📸 Preview by ID updated');
        }
    }

    closeMediaPicker();
}

async function uploadNewMedia(input) {
    if (!input.files[0]) return;

    const progress = document.getElementById('mediaUploadProgress');
    progress.classList.remove('hidden');

    const formData = new FormData();
    formData.append('file', input.files[0]);

    const endpoint = _mediaPickerIsSlide ? '/api/files/slide' : '/api/files';

    try {
        const res = await fetch(endpoint, {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${getToken()}` },
            body: formData,
        });
        const data = await res.json();

        if (!res.ok) {
            alert(data.error || data.message || 'Upload error.');
            return;
        }

        selectMedia(data.file.url, data.file.file_name);
        if (_mediaPickerIsSlide && data.mobile) {
            const info = document.getElementById('mediaSlideInfo');
            if (info) {
                info.textContent = '✅ Desktop: ' + data.file.file_name + '  |  Mobile: ' + data.mobile.file_name;
                info.classList.remove('hidden');
                setTimeout(() => info.classList.add('hidden'), 6000);
            }
        }
        await loadMediaFiles();
    } catch (e) {
        alert('Error occurred while uploading media.');
    } finally {
        progress.classList.add('hidden');
        input.value = '';
    }
}

/* Boş image row ekle */
function addImageRow(listId) {
    const list = document.getElementById(listId);
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
        <div class="w-10 h-10 rounded-lg bg-gray-100 border border-gray-200 flex-shrink-0 flex items-center justify-center text-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <input type="text" class="field-input image-url-input" placeholder="storage/uploads/...">
        <button type="button" onclick="openMediaPicker(this.previousElementSibling)"
            class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-sm transition">📁</button>
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

/* ══════════════════════════════════════════════
   DEFAULT TEMPLATE — Section JS
   ══════════════════════════════════════════════ */

function toggleSectionEnabled(btn) {
    const input = btn.querySelector('.section-enabled');
    const isOn = input.value === '1';
    input.value = isOn ? '0' : '1';
    btn.classList.toggle('bg-blue-500', !isOn);
    btn.classList.toggle('bg-gray-300', isOn);
    const dot = btn.querySelector('span');
    dot.classList.toggle('translate-x-4', !isOn);
    dot.classList.toggle('translate-x-0.5', isOn);
}

function collapseSection(btn) {
    const body = btn.closest('.section-block').querySelector('.section-body');
    const chevron = btn.querySelector('.section-chevron');
    body.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

function addSection(type) {
    const list = document.getElementById('default_sections_list');
    const templates = {
        hero:    () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-hero-title" placeholder="Title"></div><div><label class="field-label capitalize">Sub Title</label><input type="text" class="field-input sec-hero-subtitle" placeholder="Sub Text"></div><div><label class="field-label capitalize">Description</label><textarea class="field-input sec-hero-description" rows="10" placeholder="Description..."></textarea></div><div><label class="field-label capitalize">Image</label><div class="flex gap-2"><input type="text" class="field-input sec-hero-image image-url-input" placeholder="storage/uploads/..."><button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-sm transition">📁</button></div></div><div><label class="field-label capitalize">Bullet List</label><div class="sec-bullets-list space-y-2 mb-2"></div><button type="button" onclick="addSectionBullet(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Bullet</button></div><div class="grid grid-cols-2 gap-3"><div><label class="field-label capitalize">Button Text</label><input type="text" class="field-input sec-hero-btn-text" placeholder="More Info"></div><div><label class="field-label capitalize">Button URL</label><input type="text" class="field-input sec-hero-btn-url" placeholder="#"></div></div>`,
        bullets: () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-bullets-heading" placeholder="Title"></div><div><label class="field-label capitalize">Sub Title</label><input type="text" class="field-input sec-bullets-subtitle" placeholder="Sub Text"></div><div><label class="field-label capitalize">Description</label><textarea class="field-input sec-bullets-description" rows="10" placeholder="Description..."></textarea></div><div><label class="field-label capitalize">Maddeler</label><div class="sec-bullets-list space-y-2 mb-2"></div><button type="button" onclick="addSectionBullet(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Bullet</button></div>`,
        cards:   () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-cards-heading" placeholder="Title"></div><div><label class="field-label capitalize">Sub Title</label><input type="text" class="field-input sec-cards-subtitle" placeholder="Sub Text"></div><div class="flex items-center gap-2"><input type="checkbox" class="sec-cards-dark w-4 h-4 accent-blue-600"><label class="text-xs font-semibold text-gray-600">Dark Theme</label></div><div><label class="field-label capitalize">Cards</label><div class="sec-items-list space-y-3 mb-2"></div><button type="button" onclick="addSectionCard(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Card</button></div>`,
        images:  () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-images-heading" placeholder="Gallery Title"></div><div><label class="field-label capitalize">Images</label><div class="sec-items-list space-y-2 mb-2"></div><button type="button" onclick="addSectionImageRow(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Image</button></div>`,
        text:    () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-text-heading" placeholder="Title (Optional)"></div><div><label class="field-label capitalize">Text</label><textarea class="field-input sec-text-body" rows="6" placeholder="Serbest Text..."></textarea></div>`,
        cta:     () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-cta-heading" placeholder="Lets go!"></div><div><label class="field-label capitalize">Text</label><textarea class="field-input sec-cta-text" rows="10" placeholder="Description..."></textarea></div><div class="grid grid-cols-2 gap-3"><div><label class="field-label capitalize">1. Button</label><input type="text" class="field-input sec-cta-btn1-text" placeholder="Contact Now"></div><div><label class="field-label capitalize">URL</label><input type="text" class="field-input sec-cta-btn1-url" placeholder="/contact"></div><div><label class="field-label capitalize">2. Button</label><input type="text" class="field-input sec-cta-btn2-text" placeholder="More Info"></div><div><label class="field-label capitalize">URL</label><input type="text" class="field-input sec-cta-btn2-url" placeholder="/features"></div></div>`,
        team:    () => `<div><label class="field-label capitalize">Title</label><input type="text" class="field-input sec-team-heading" placeholder="Our Team"></div><div><label class="field-label capitalize">Sub Text</label><input type="text" class="field-input sec-team-subtext" placeholder=""></div><div><label class="field-label capitalize">Members</label><div class="sec-items-list space-y-3 mb-2"></div><button type="button" onclick="addTeamMember(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ Add Member</button></div>`,
    };
    const labels = { hero:'Hero', bullets:'Bullet List', cards:'Cards', images:'Gallery', text:'Text Block', cta:'Call to Action', team:'Team' };
    const colors = { hero:'bg-blue-500', bullets:'bg-cyan-500', cards:'bg-indigo-500', images:'bg-green-500', text:'bg-gray-500', cta:'bg-blue-900', team:'bg-purple-500' };

    const div = document.createElement('div');
    div.className = 'section-block border border-gray-100 rounded-2xl bg-white shadow-sm overflow-hidden';
    div.dataset.type = type;
    div.innerHTML = `
        <div class="flex items-center gap-3 px-5 py-3 bg-gray-50 border-b border-gray-100">
            <span class="w-2 h-2 rounded-full ${colors[type]}"></span>
            <span class="text-sm font-bold text-gray-700 flex-1">${labels[type]}</span>
            <button type="button" onclick="toggleSectionEnabled(this)"
                class="section-toggle relative inline-flex items-center w-9 h-5 rounded-full transition-colors bg-blue-500">
                <span class="absolute w-4 h-4 bg-white rounded-full shadow transition-transform translate-x-4"></span>
                <input type="hidden" class="section-enabled" value="1">
            </button>
            <button type="button" onclick="collapseSection(this)" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4 section-chevron transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <button type="button" onclick="this.closest('.section-block').remove()" class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="section-body p-5 space-y-4">${templates[type]()}</div>`;
    list.appendChild(div);

    // icon picker'ları başlat
    div.querySelectorAll('.icon-picker-grid').forEach(g => renderIconPicker(g, g.dataset.selected || 'check'));
}

function addSectionBullet(btn) {
    const list = btn.previousElementSibling;
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <input type="text" class="field-input" placeholder="Bullet">
        <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>`;
    list.appendChild(div);
}

function addSectionCard(btn) {
    const list = btn.previousElementSibling;
    const div = document.createElement('div');
    div.className = 'card-row border border-gray-100 rounded-xl p-3 space-y-2 bg-gray-50';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
            <button type="button" onclick="removeRow(this)" class="text-red-400"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <input type="text" class="field-input sec-card-title" placeholder="Card Title">
        <textarea class="field-input sec-card-text" rows="10" placeholder="Description..."></textarea>
        <div>
            <label class="field-label capitalize">Icon or Image</label>
            <div class="space-y-2">
                <div class="flex gap-2 mb-2">
                    <button type="button" class="card-icon-tab flex-1 px-3 py-2 rounded-lg text-xs font-bold border-2 bg-blue-50 border-blue-400 text-blue-600 transition" onclick="switchCardTab(this, 'icon')">🎯 Icon</button>
                    <button type="button" class="card-image-tab flex-1 px-3 py-2 rounded-lg text-xs font-bold border-2 border-gray-200 text-gray-600 hover:border-blue-400 transition" onclick="switchCardTab(this, 'image')">🖼️ Image</button>
                </div>
                <div class="card-icon-view">
                    <div class="icon-picker-grid" data-selected=""></div>
                    <input type="hidden" class="card-icon" value="">
                </div>
                <div class="card-image-view hidden">
                    <div class="flex gap-2">
                        <input type="text" class="field-input card-image" placeholder="Image URL" oninput="if(this.value.trim()) switchCardTab(this.closest('.card-row').querySelector('.card-image-tab'), 'image')">
                        <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
                        <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
    list.appendChild(div);
    renderIconPicker(div.querySelector('.icon-picker-grid'), 'check');
    reinitSortable(list);
}

function addSectionImageRow(btn) {
    const list = btn.previousElementSibling;
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
        <div class="w-10 h-10 rounded-lg bg-gray-100 border border-gray-200 flex-shrink-0 flex items-center justify-center text-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <input type="text" class="field-input image-url-input" placeholder="storage/uploads/...">
        <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
        <button type="button" onclick="removeRow(this)" class="text-red-400 flex-shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>`;
    list.appendChild(div);
    reinitSortable(list);
}

function addTeamMember(btn) {
    const list = btn.previousElementSibling;
    const div = document.createElement('div');
    div.className = 'card-row border border-gray-100 rounded-xl p-3 space-y-2 bg-gray-50';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
            <button type="button" onclick="removeRow(this)" class="text-red-400"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <input type="text" class="field-input sec-member-name" placeholder="Full Name">
        <input type="text" class="field-input sec-member-title" placeholder="Title">
        <textarea class="field-input sec-member-bio" rows="10" placeholder="Biography..."></textarea>
        <div class="flex gap-2">
            <input type="text" class="field-input sec-member-photo image-url-input" placeholder="Photo URL">
            <button type="button" onclick="openMediaPicker(this.previousElementSibling)" class="flex-shrink-0 px-2 py-1.5 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-xs transition">📁</button>
        </div>`;
    list.appendChild(div);
    reinitSortable(list);
}

/* collectData default template */
function collectDefaultSections() {
    return Array.from(document.querySelectorAll('#default_sections_list .section-block')).map(block => {
        const type    = block.dataset.type;
        const enabled = block.querySelector('.section-enabled')?.value === '1';
        const g = sel => block.querySelector(sel)?.value?.trim() || '';
        const gAll = sel => Array.from(block.querySelectorAll(sel)).map(el => el.value.trim()).filter(Boolean);

        let data = {};

        if (type === 'hero') {
            data = {
                title:       g('.sec-hero-title'),
                subtitle:    g('.sec-hero-subtitle'),
                description: g('.sec-hero-description'),
                image:       g('.sec-hero-image'),
                btn_text:    g('.sec-hero-btn-text'),
                btn_url:     g('.sec-hero-btn-url'),
                bullets:     Array.from(block.querySelectorAll('.sec-bullets-list .bullet-row input[type=text]')).map(i => i.value.trim()).filter(Boolean),
            };
        } else if (type === 'bullets') {
            data = {
                heading: g('.sec-bullets-heading'),
                subtext: g('.sec-bullets-subtext'),
                items:   Array.from(block.querySelectorAll('.sec-bullets-list .bullet-row input[type=text]')).map(i => i.value.trim()).filter(Boolean),
            };
        } else if (type === 'cards') {
            data = {
                heading: g('.sec-cards-heading'),
                subtext: g('.sec-cards-subtext'),
                dark:    block.querySelector('.sec-cards-dark')?.checked || false,
                items:   Array.from(block.querySelectorAll('.sec-items-list .card-row')).map(row => {
                    const icon = row.querySelector('.card-icon')?.value?.trim() || '';
                    const image = row.querySelector('.card-image')?.value?.trim() || '';
                    return {
                        title: row.querySelector('.sec-card-title')?.value.trim() || '',
                        text:  row.querySelector('.sec-card-text')?.value.trim()  || '',
                        // Eğer image seçildiyse image, değilse icon, ikisi de yoksa default check
                        icon:  image || icon || 'check',
                    };
                }).filter(c => c.title || c.text),
            };
        } else if (type === 'images') {
            data = {
                heading: g('.sec-images-heading'),
                items:   gAll('.sec-items-list .image-url-input'),
            };
        } else if (type === 'text') {
            data = { heading: g('.sec-text-heading'), body: g('.sec-text-body') };
        } else if (type === 'cta') {
            data = {
                heading:   g('.sec-cta-heading'),
                text:      g('.sec-cta-text'),
                btn1_text: g('.sec-cta-btn1-text'),
                btn1_url:  g('.sec-cta-btn1-url'),
                btn2_text: g('.sec-cta-btn2-text'),
                btn2_url:  g('.sec-cta-btn2-url'),
            };
        } else if (type === 'team') {
            data = {
                heading: g('.sec-team-heading'),
                subtext: g('.sec-team-subtext'),
                members: Array.from(block.querySelectorAll('.sec-items-list .card-row')).map(row => ({
                    name:  row.querySelector('.sec-member-name')?.value.trim()  || '',
                    title: row.querySelector('.sec-member-title')?.value.trim() || '',
                    bio:   row.querySelector('.sec-member-bio')?.value.trim()   || '',
                    photo: row.querySelector('.sec-member-photo')?.value.trim() || '',
                })).filter(m => m.name),
            };
        }

        return { type, enabled, data };
    });
}
const ICONS = {
    shield:    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
    lightning: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
    flask:     '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>',
    heart:     '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
    globe:     '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    star:      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
    cog:       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
    wind:      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>',
    eye:       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>',
    chip:      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H7a2 2 0 00-2 2v2M9 3h6M9 3V1m6 2h2a2 2 0 012 2v2m0 6v2a2 2 0 01-2 2h-2m0 0H9m0 0H7a2 2 0 01-2-2v-2m0 0V9m0 0V7"/>',
    check:     '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
    chart:     '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
    home:      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
    office:    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
    plus:      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>',
    recycle:   '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
};

/* ══════════════════════════════════════════════
   CARD TAB SWITCHER — Icon vs Image
   ══════════════════════════════════════════════ */
function switchCardTab(tabBtn, type) {
    const cardRow = tabBtn.closest('.card-row');
    const iconView = cardRow.querySelector('.card-icon-view');
    const imageView = cardRow.querySelector('.card-image-view');
    const iconTabBtn = cardRow.querySelector('.card-icon-tab');
    const imageTabBtn = cardRow.querySelector('.card-image-tab');

    if (type === 'icon') {
        iconView.classList.remove('hidden');
        imageView.classList.add('hidden');
        iconTabBtn.classList.add('bg-blue-50', 'border-blue-400', 'text-blue-600');
        iconTabBtn.classList.remove('border-gray-200', 'text-gray-600');
        imageTabBtn.classList.remove('bg-blue-50', 'border-blue-400', 'text-blue-600');
        imageTabBtn.classList.add('border-gray-200', 'text-gray-600');
    } else {
        imageView.classList.remove('hidden');
        iconView.classList.add('hidden');
        imageTabBtn.classList.add('bg-blue-50', 'border-blue-400', 'text-blue-600');
        imageTabBtn.classList.remove('border-gray-200', 'text-gray-600');
        iconTabBtn.classList.remove('bg-blue-50', 'border-blue-400', 'text-blue-600');
        iconTabBtn.classList.add('border-gray-200', 'text-gray-600');
    }
}

/* ══════════════════════════════════════════════
   İKON PICKER — render & seç
   ══════════════════════════════════════════════ */
function renderIconPicker(container, selectedKey) {
    container.innerHTML = '';
    Object.keys(ICONS).forEach(key => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.title = key;
        btn.dataset.icon = key;
        const isSelected = key === selectedKey;
        btn.className = `p-2 rounded-lg border-2 transition-all hover:border-blue-400 hover:bg-blue-50 ${isSelected ? 'border-blue-500 bg-blue-50' : 'border-gray-200 bg-white'}`;
        btn.innerHTML = `<svg class="w-5 h-5 ${isSelected ? 'text-blue-600' : 'text-gray-400'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">${ICONS[key]}</svg>`;
        btn.onclick = () => {
            const cardRow = container.closest('.card-row');
            const hiddenInput = cardRow.querySelector('.card-icon');
            hiddenInput.value = key;
            renderIconPicker(container, key);
        };
        container.appendChild(btn);
    });
    container.className = 'icon-picker-grid grid grid-cols-8 gap-1.5 mt-1';
}

/* Sayfa yüklenince tümünü başlat */
document.addEventListener('DOMContentLoaded', () => {
    // Icon pickers & Card tab switcher
    document.querySelectorAll('.icon-picker-grid').forEach(grid => {
        const selected = grid.dataset.selected || '';
        const cardRow = grid.closest('.card-row');
        if (cardRow) {
            const imageInput = cardRow.querySelector('.card-image');
            // Eğer image varsa image tab'ını aç
            if (imageInput && imageInput.value.trim()) {
                switchCardTab(cardRow.querySelector('.card-image-tab'), 'image');
            }
        }
        renderIconPicker(grid, selected || 'check');
    });
    renderCardNumbers();

    // Emoji picker
    buildEmojiPicker();
    document.getElementById('emojiPickerModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeEmojiPicker();
    });

    // Media picker
    document.getElementById('mediaPickerModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeMediaPicker();
    });

    // Sortable — tüm listeler
    initAllSortable();

    // Slides içindeki buton listelerini sortable yap
    document.querySelectorAll('.slide-buttons-list').forEach(l => makeSortable(l));

    // ── Karakter sayacı ──────────────────────────
    const metaTitleInput = document.getElementById('metaTitle');
    const metaDescInput  = document.getElementById('metaDescription');

    function updateCount(input, countId, limit) {
        const len = input.value.length;
        const el  = document.getElementById(countId);
        if (!el) return;
        el.textContent = len;
        el.className   = len > limit ? 'text-red-500 font-bold' : 'text-gray-400';
    }

    if (metaTitleInput) {
        updateCount(metaTitleInput, 'metaTitleCount', 60);
        metaTitleInput.addEventListener('input', () => updateCount(metaTitleInput, 'metaTitleCount', 60));
    }
    if (metaDescInput) {
        updateCount(metaDescInput, 'metaDescCount', 160);
        metaDescInput.addEventListener('input', () => updateCount(metaDescInput, 'metaDescCount', 160));
    }
});

function initAllSortable() {
    // Sabit listeler (bullet, card, image, target)
    const staticLists = [
        '#slides_list', '#hero_bullets_list',
        '#features_bullets_list',
        '#feature_cards_list',
        '#mission_targets_list',
        '#features_hero_bullets_list',
        '#features_images_list',
        '#process_steps_list',
        '#advantages_list',
        '#app_cards_list',
        '#target_cards_list',
        '#features_gallery_list',
        '#about_images_list'
    ];
    staticLists.forEach(sel => {
        const el = document.querySelector(sel);
        if (el) makeSortable(el);
    });

    // Default sections listesi
    const secList = document.getElementById('default_sections_list');
    if (secList) {
        new Sortable(secList, {
            animation: 200,
            handle: '.drag-handle',
            ghostClass: 'opacity-40',
        });
    }

    // Section içindeki itemler (cards, images, team members vb.)
    document.querySelectorAll('.sec-items-list').forEach(list => makeSortable(list));
}

function makeSortable(el) {
    new Sortable(el, {
        animation: 200,
        handle: '.drag-handle',
        ghostClass: 'opacity-40',
    });
}

// Yeni eklenen listelere de sortable uygula (addCard, addBullet sonrası çağrılır)
function reinitSortable(listEl) {
    if (listEl && !listEl._sortable) {
        makeSortable(listEl);
    }
}

/* ══════════════════════════════════════════════
   DYNAMIC ADD HELPERS
   ══════════════════════════════════════════════ */
function removeRow(btn) {
    btn.closest('.bullet-row, .card-row').remove();
    renderCardNumbers();
}

function renderCardNumbers() {
    document.querySelectorAll('#feature_cards_list .card-row').forEach((row, i) => {
        const label = row.querySelector('span.text-xs');
        if (label) label.textContent = `Card ${i + 1}`;
    });
}


/* ══════════════════════════════════════════════
   SLIDES
   ══════════════════════════════════════════════ */
function addSlide() {
    const list = document.getElementById('slides_list');
    const num  = list.querySelectorAll('.slide-row').length + 1;
    const div  = document.createElement('div');
    div.className = 'slide-row border border-gray-100 rounded-xl bg-gray-50 overflow-hidden';
    div.innerHTML = `
        <div class="flex items-center gap-3 px-4 py-2.5 bg-gray-100 border-b border-gray-200">
            <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
            <span class="text-xs font-bold text-gray-500 flex-1">Slide ${num}</span>
            <button type="button" onclick="toggleSlide(this)" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4 slide-chevron transition-transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <button type="button" onclick="this.closest('.slide-row').remove(); renumberSlides()" class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="slide-body p-4 space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div><label class="field-label capitalize">Subtitle</label>
                    <input type="text" class="field-input slide-subtitle" placeholder="Clean Air Solutions"></div>
                <div><label class="field-label capitalize">Title</label>
                    <input type="text" class="field-input slide-title" placeholder="FlexAir Technology"></div>
            </div>
            <div><label class="field-label capitalize">Description</label>
                <textarea class="field-input slide-description" rows="10" placeholder="Description..."></textarea></div>
            <div>
                <label class="field-label capitalize">Background Image <span style="font-weight:400;font-size:.7rem;color:#9ca3af">(boş = mavi gradient)</span></label>
                <div class="bullet-row flex items-center gap-2">
                    <div class="w-10 h-10 rounded-lg bg-gray-200 flex-shrink-0 flex items-center justify-center text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <input type="text" class="field-input slide-image image-url-input" data-desktop="" data-mobile="" placeholder="storage/uploads/...">
                    <button type="button" onclick="openMediaPicker(this.previousElementSibling, true)" class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 text-sm transition">📁 Slide</button>
                    <button type="button" onclick="clearImage(this)" class="text-red-400 hover:text-red-600 flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
            </div>
            <div>
                <label class="field-label capitalize">Butonlar</label>
                <div class="slide-buttons-list space-y-2 mb-2"></div>
                <button type="button" onclick="addSlideButton(this)" class="w-full py-1.5 rounded-xl border-2 border-dashed border-gray-200 text-xs text-gray-400 hover:border-blue-400 hover:text-blue-500 transition">+ ButtonEkle</button>
            </div>
        </div>`;
    list.appendChild(div);
    makeSortable(div.querySelector('.slide-buttons-list'));
}

function addSlideButton(btn) {
    const list = btn.previousElementSibling;
    const div  = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
        <input type="text" class="field-input slide-btn-text" placeholder="ButtonYazısı">
        <input type="text" class="field-input slide-btn-url w-36" placeholder="/features">
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

function toggleSlide(btn) {
    const body    = btn.closest('.slide-row').querySelector('.slide-body');
    const chevron = btn.querySelector('.slide-chevron');
    body.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

function renumberSlides() {
    document.querySelectorAll('#slides_list .slide-row').forEach((row, i) => {
        const label = row.querySelector('.text-xs.font-bold');
        if (label) label.textContent = `Slide ${i + 1}`;
    });
}

function collectSlides() {
    return Array.from(document.querySelectorAll('#slides_list .slide-row')).map(row => {
        const imgInput = row.querySelector('.slide-image');
        const rawValue = imgInput ? imgInput.value.trim() : '';
        
        let imageData = null;

        // Eğer input içi doluysa ve Blade hatasından ötürü yanlışlıkla "Array" yazmıyorsa işlem yap
        if (rawValue && rawValue !== 'Array') {
            let desktopUrl = rawValue;
            let mobileUrl = imgInput.dataset.mobile || '';

            // Akıllı Eşleştirme Sistemi (Kusursuz çalışan mekanizma):
            // Eğer elimizde bir desktop url var ama mobile url henüz üretilmemişse (yeni yükleme veya seçim esnasında)
            // ve dosya bir slide resmi (.webp) ise, kurallı olarak sonuna '-mobile.webp' ekleyip mobil yolu oluşturuyoruz.
            if (!mobileUrl && desktopUrl.includes('/slides/') && desktopUrl.endsWith('.webp') && !desktopUrl.includes('-mobile.webp')) {
                mobileUrl = desktopUrl.replace('.webp', '-mobile.webp');
            }

            // Tam istediğiniz ["desktop:URL", "mobile:URL"] array formatını hazırlıyoruz
            if (desktopUrl) {
                imageData = [ `desktop:${desktopUrl}` ];
                if (mobileUrl) {
                    imageData.push(`mobile:${mobileUrl}`);
                }
            }
        }

        return {
            subtitle:    row.querySelector('.slide-subtitle')?.value.trim()    || '',
            title:       row.querySelector('.slide-title')?.value.trim()       || '',
            description: row.querySelector('.slide-description')?.value.trim() || '',
            image:       imageData, // Veritabanına gidecek array yapısı
            buttons:     Array.from(row.querySelectorAll('.slide-buttons-list .bullet-row')).map(b => ({
                text: b.querySelector('.slide-btn-text')?.value.trim() || '',
                url:  b.querySelector('.slide-btn-url')?.value.trim()  || '',
            })).filter(b => b.text),
        };
    });
}

/* Basit bullet (tek input) */
function addBullet(listId) {
    const list = document.getElementById(listId);
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <input type="text" class="field-input bullet-input" placeholder="Bullet Text">
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

/* Feature bullet (başlık + Description) */
function addFeatureBullet() {
    const list = document.getElementById('features_bullets_list');
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-start gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0 mt-2">⠿</span>
        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <div class="flex-1 grid grid-cols-2 gap-2">
            <input type="text" class="field-input bullet-title" placeholder="Title">
            <input type="text" class="field-input bullet-text" placeholder="Description">
        </div>
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0 mt-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

/* Feature card (başlık + Description + ikon seçici) */
function addCard() {
    const list = document.getElementById('feature_cards_list');
    const div = document.createElement('div');
    div.className = 'card-row border border-gray-100 rounded-xl p-4 space-y-3 bg-gray-50';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Card</span>
            </div>
            <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div><label class="field-label capitalize">Title</label>
            <input type="text" class="field-input card-title" placeholder="Card Title"></div>
        <div><label class="field-label capitalize">Description</label>
            <textarea class="field-input card-text" rows="10" placeholder="Card Description..."></textarea></div>
        <div><label class="field-label capitalize">Icon</label>
            <div class="icon-picker-grid"></div>
            <input type="hidden" class="card-icon" value="shield">
        </div>`;
    list.appendChild(div);
    const grid = div.querySelector('.icon-picker-grid');
    renderIconPicker(grid, 'shield');
    renderCardNumbers();
}

/* Process step */
function addProcessStep() {
    const list = document.getElementById('process_steps_list');
    const num = list.children.length + 1;
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-start gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0 mt-2">⠿</span>
        <span class="text-xs font-black text-blue-300 w-6 mt-2 flex-shrink-0">${String(num).padStart(2,'0')}</span>
        <div class="flex-1 grid grid-cols-2 gap-2">
            <input type="text" class="field-input step-title" placeholder="Title">
            <input type="text" class="field-input step-text" placeholder="Description">
        </div>
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0 mt-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

/* Target card (emoji picker + title) */
function addTargetCard() {
    const list = document.getElementById('target_cards_list');
    const div = document.createElement('div');
    div.className = 'bullet-row flex items-center gap-2';
    div.innerHTML = `
        <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500 flex-shrink-0">⠿</span>
        <button type="button"
            class="emoji-trigger flex-shrink-0 w-12 h-10 rounded-lg border border-gray-200 bg-white text-2xl hover:border-blue-400 transition flex items-center justify-center"
            onclick="openEmojiPicker(this)">❓</button>
        <input type="hidden" class="target-emoji" value="❓">
        <input type="text" class="field-input target-title" placeholder="Hospitals & Clinics">
        <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600 flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(div);
}

/* App card */
function addAppCard() {
    const list = document.getElementById('app_cards_list');
    const div = document.createElement('div');
    div.className = 'card-row border border-gray-100 rounded-xl p-4 space-y-3 bg-gray-50';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="drag-handle cursor-move text-gray-300 hover:text-gray-500">⠿</span>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Card</span>
            </div>
            <button type="button" onclick="removeRow(this)" class="text-red-400 hover:text-red-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div><label class="field-label capitalize">Title</label>
            <input type="text" class="field-input app-title" placeholder="Hospitals"></div>
        <div><label class="field-label capitalize">Description</label>
            <textarea class="field-input app-text" rows="10" placeholder="Description..."></textarea></div>
        <div><label class="field-label capitalize">Image URL</label>
            <div class="flex gap-2">
                <input type="text" class="field-input app-image" placeholder="src/media/hospital.png">
                <button type="button" onclick="openMediaPicker(this.previousElementSibling)"
                    class="flex-shrink-0 px-2.5 py-2 rounded-lg border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 text-sm transition">📁</button>
            </div></div>`;
    list.appendChild(div);
}

/* ══════════════════════════════════════════════
   collectData — template'e göre DOM'dan veri topla
   ══════════════════════════════════════════════ */
const v   = id => { const el = document.getElementById(id); return el ? el.value.trim() : ''; };
const all = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

function collectBullets(listId) {
    return all(`#${listId} .bullet-input`).map(i => i.value.trim()).filter(Boolean);
}

function collectData() {
    const tpl = '{{ $page->template }}';

    if (tpl === 'home') {
        return {
            slides: collectSlides(),
            features_section: {
                heading: v('features_heading'),
                subtext: v('features_subtext'),
                bullets: all('#features_bullets_list .bullet-row').map(row => ({
                    title: row.querySelector('.bullet-title')?.value.trim() || '',
                    text:  row.querySelector('.bullet-text')?.value.trim()  || '',
                })).filter(b => b.title || b.text),
                cards: all('#feature_cards_list .card-row').map(row => ({
                    title: row.querySelector('.card-title')?.value.trim() || '',
                    text:  row.querySelector('.card-text')?.value.trim()  || '',
                    icon:  row.querySelector('.card-icon')?.value         || 'shield',
                })).filter(c => c.title || c.text),
            },
            about_section: {
                heading: v('about_heading'),
                text:    v('about_text'),
                image:   v('about_image'),
            },
            target_section: {
                heading: v('target_heading'),
                targets: all('#target_cards_list .bullet-row').map(row => ({
                    emoji: row.querySelector('.target-emoji')?.value.trim() || '',
                    title: row.querySelector('.target-title')?.value.trim() || '',
                })).filter(t => t.title),
            },
            meta: {
                title:       v('metaTitle'),
                description: v('metaDescription'),
                keywords:    v('metaKeywords'),
            },
            og: {
                title:       v('ogTitle'),
                description: v('ogDescription'),
                image:       v('ogImage'),
            }
        };
    }

    if (tpl === 'about') {
        return {
            hero: { heading: v('hero_heading'), text: v('hero_text'), image: v('hero_image') },
            mission: {
                heading: v('mission_heading'),
                quote:   v('mission_quote'),
                text:    v('mission_text'),
                targets: collectBullets('mission_targets_list'),
            },
            about_images: all('#about_images_list .image-url-input').map(i => i.value.trim()).filter(Boolean),                     
            team: {
                heading: v('team_heading'),
                subtext: v('team_subtext'),
                member:  { name: v('member_name'), title: v('member_title'), bio: v('member_bio'), photo: v('member_photo') },
            },
            meta: {
                title:       v('metaTitle'),
                description: v('metaDescription'),
                keywords:    v('metaKeywords'),
            },
            og: {
                title:       v('ogTitle'),
                description: v('ogDescription'),
                image:       v('ogImage'),
            }
        };
    }

    if (tpl === 'features') {
        return {
            hero: {
                title:       v('hero_title'),
                subtitle:    v('hero_subtitle'),
                description: v('hero_description'),
                bullets:     collectBullets('features_hero_bullets_list'),
                images:      all('#features_images_list .image-url-input').map(i => i.value.trim()).filter(Boolean),
            },
            gallery:{
                title: v('gallery_title'),
                items: all('#features_gallery_list .image-url-input').map(i => i.value.trim()).filter(Boolean),
            },
            process_steps: all('#process_steps_list .bullet-row').map((row, i) => ({
                step:  i + 1,
                title: row.querySelector('.step-title')?.value.trim() || '',
                text:  row.querySelector('.step-text')?.value.trim()  || '',
            })).filter(s => s.title || s.text),
            advantages: collectBullets('advantages_list'),
            meta: {
                title:       v('metaTitle'),
                description: v('metaDescription'),
                keywords:    v('metaKeywords'),
            },
            og: {
                title:       v('ogTitle'),
                description: v('ogDescription'),
                image:       v('ogImage'),
            }
        };
    }

    if (tpl === 'applications') {
        return {
            hero: { title: v('hero_title'), text: v('hero_text') },
            applications: all('#app_cards_list .card-row').map(row => ({
                title: row.querySelector('.app-title')?.value.trim() || '',
                text:  row.querySelector('.app-text')?.value.trim()  || '',
                image: row.querySelector('.app-image')?.value.trim() || '',
            })).filter(a => a.title || a.text),
            meta: {
                title:       v('metaTitle'),
                description: v('metaDescription'),
                keywords:    v('metaKeywords'),
            },
            og: {
                title:       v('ogTitle'),
                description: v('ogDescription'),
                image:       v('ogImage'),
            }
        };
    }

    if (tpl === 'contact') {
        return {
            hero:    { title: v('hero_title'), text: v('hero_text') },
            contact: { address: v('contact_address'), phone: v('contact_phone'), email: v('contact_email'), map_embed: v('contact_map') },
            meta: {
                title:       v('metaTitle'),
                description: v('metaDescription'),
                keywords:    v('metaKeywords'),
            },
            og: {
                title:       v('ogTitle'),
                description: v('ogDescription'),
                image:       v('ogImage'),
            }
        };
    }

    return {
        meta: {
            title:       v('metaTitle'),
            description: v('metaDescription'),
            keywords:    v('metaKeywords'),
        },
        og: {
            title:       v('ogTitle'),
            description: v('ogDescription'),
            image:       v('ogImage'),
        },
        sections: collectDefaultSections(),
    };
}

/* ══════════════════════════════════════════════
   isActive toggle
   ══════════════════════════════════════════════ */
let isActive = {{ $page->is_active ? 'true' : 'false' }};
function toggleIsActive() {
    isActive = !isActive;
    const btn = document.getElementById('activeToggle');
    const dot = btn.querySelector('span');
    if (isActive) { btn.classList.replace('bg-gray-300','bg-green-500'); dot.classList.replace('translate-x-1','translate-x-5'); }
    else          { btn.classList.replace('bg-green-500','bg-gray-300'); dot.classList.replace('translate-x-5','translate-x-1'); }
}

/* ══════════════════════════════════════════════
   Token
   ══════════════════════════════════════════════ */
function getToken() {
    return document.cookie.split(';').map(c => c.trim()).find(c => c.startsWith('token='))?.split('=')[1] || '';
}

//preview
async function previewPage() {
    const payload = {
        title: v('pageTitle'),
        slug:  v('pageSlug'),
        data:  collectData(),
    };

    try {
        const res = await fetch(`/api/pages/{{ $page->id }}/preview`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload),
        });

        if (!res.ok) { showAlert('error', 'Preview açılamadı.'); return; }
        
        document.getElementById('previewInfoModal').classList.remove('hidden');
        document.getElementById('closePreviewModalBtn').onclick = () => {
            document.getElementById('previewInfoModal').classList.add('hidden');
            window.open('/{{ $page->slug }}?preview_lang=en', '_blank');
        };

    } catch (e) {
        showAlert('error', 'An error occurred.');
    }
}

/* ══════════════════════════════════════════════
   Kaydet
   ══════════════════════════════════════════════ */
async function savePage() {
    await fetch(`/api/pages/{{ $page->id }}/preview/clear`, {
        method: 'DELETE',
        headers: { 'Authorization': `Bearer ${getToken()}` }
    }).catch(() => {});

    const payload = {
        title:     v('pageTitle'),
        slug:      v('pageSlug'),
        is_active: isActive,
        data:      collectData(),
    };

    try {
        const res = await fetch(`/api/pages/{{ $page->id }}`, {
            method: 'PUT',
            headers: { 'Authorization': `Bearer ${getToken()}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Error occurred.');
            showAlert('error', msg);
            return;
        }
        showAlert('success', 'Page saved successfully.');
        document.getElementById('translationInfoModal').classList.remove('hidden');
    } catch (e) {
        showAlert('error', 'Error occurred.');
    }
    
    // 📌 Modalı Kapatma Mantığı (Script etiketlerinin içine, fonksiyonun dışına koyabilirsin)
    document.getElementById('closeTranslationModalBtn').addEventListener('click', () => {
        document.getElementById('translationInfoModal').classList.add('hidden');
    });
}

/* ══════════════════════════════════════════════
    alert system
   ══════════════════════════════════════════════ */
function showAlert(type, message) {
    if (Array.isArray(message)) return message.forEach(msg => showAlert(type, msg));
    const container = document.getElementById('alertContainer');
    if (!container) return;

    const opts = {
        success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-700', icon: '✓' },
        error: { bg: 'bg-red-50', border: 'border-red-200', text: 'text-red-700', icon: '⚠' },
        info: { bg: 'bg-blue-50', border: 'border-blue-200', text: 'text-blue-700', icon: 'ℹ' },
    };
    const s = opts[type] || opts.info;
    const alertBox = document.createElement('div');
    alertBox.className = `rounded-xl border p-4 shadow-lg ${s.bg} ${s.border} ${s.text} flex items-start gap-3 opacity-0 transition-opacity`;
    alertBox.innerHTML = `<span class="text-lg font-bold mt-0.5">${s.icon}</span><div class="text-sm">${message}</div>`;

    container.classList.remove('hidden');
    container.appendChild(alertBox);
    requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));

    const timer = setTimeout(() => { alertBox.remove(); if (!container.children.length) container.classList.add('hidden'); }, 4000);
    alertBox.addEventListener('mouseenter', () => clearTimeout(timer));
}

</script>
@endpush

@push('styles')
<style>
.field-label capitalize { display:block; font-size:.72rem; font-weight:700; color:#6b7280; margin-bottom:.3rem; text-transform:uppercase; letter-spacing:.04em; }
.field-input { width:100%; padding:.5rem .75rem; border-radius:.65rem; border:1px solid #e5e7eb; font-size:.875rem; color:#111827; outline:none; transition:all .15s; background:#fff; }
.field-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
textarea.field-input { resize:vertical; }
</style>
@endpush
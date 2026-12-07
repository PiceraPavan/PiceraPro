@extends('layouts.app')

@section('title', 'Upload Photo | Picera Pro')

@push('styles')
    <style>
        /* Base Layout */
        .ftf-page-wrap {
            background: #ffffff;
            min-height: 100vh;
            padding: 40px 20px 100px 20px;
            /* bottom padding for footer bar */
            font-family: system-ui, -apple-system, sans-serif;
            position: relative;
        }

        .ftf-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Top Tabs */
        .ftf-top-tabs {
            display: flex;
            justify-content: center;
            gap: 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 40px;
        }

        .ftf-tab-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 16px;
            font-size: 15px;
            font-weight: 500;
            color: #64748b;
            background: transparent;
            border: 0;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: .2s;
        }

        .ftf-tab-btn svg {
            width: 18px;
            height: 18px;
        }

        .ftf-tab-btn:hover {
            color: #0f172a;
        }

        .ftf-tab-btn.active {
            color: #0f172a;
            border-bottom-color: #6366f1;
            /* Primary ring color */
        }

        /* Panels */
        .ftf-panel {
            display: none;
            text-align: center;
        }

        .ftf-panel.active {
            display: block;
        }

        /* Action Buttons (Increased Size) */
        .ftf-action-btns {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .ftf-btn-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 36px;
            /* Increased padding */
            font-size: 15px;
            /* Increased font size */
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            border: 0;
            color: #fff;
            transition: .2s;
        }

        .ftf-btn-pill:hover {
            opacity: 0.9;
        }

        .ftf-btn-orange {
            background: #6366f1;
        }

        /* Changed to match ring theme */
        .ftf-btn-green {
            background: #10b981;
        }

        /* Link Inputs */
        .ftf-link-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: left;
        }

        .ftf-linkrow {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .ftf-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: .2s;
        }

        .ftf-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .15);
            /* matches ring/50 */
        }

        .ftf-btn-outline {
            background: #fff;
            color: #6366f1;
            border: 1px solid #6366f1;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .ftf-btn-outline:hover {
            background: #eef2ff;
        }

        /* File List */
        .ftf-file-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .ftf-file-item {
            display: flex;
            align-items: center;
            background: #f8fafc;
            padding: 15px 20px;
            border-radius: 8px;
            gap: 20px;
        }

        .ftf-file-thumb {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            background: #e2e8f0;
            flex-shrink: 0;
        }

        .ftf-file-thumb-icon {
            width: 100px;
            height: 100px;
            border-radius: 6px;
            background: #eef2ff;
            color: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            flex-shrink: 0;
        }

        .ftf-file-name {
            flex: 1;
            font-size: 15px;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ftf-file-size {
            font-size: 14px;
            color: #64748b;
            width: 80px;
            text-align: right;
        }

        .ftf-warning-box {
            border: 1px solid #fca5a5;
            background: #fff;
            color: #b91c1c;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.3;
            width: 160px;
            text-align: center;
        }

        .ftf-btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ef4444;
            color: #fff;
            border: 0;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: opacity .2s;
        }

        .ftf-btn-delete:hover {
            opacity: 0.9;
        }

        /* Fixed Bottom Bar */
        .ftf-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .ftf-btn-back {
            font-size: 15px;
            color: #0f172a;
            text-decoration: none;
            font-weight: 500;
            transition: .2s;
        }

        .ftf-btn-back:hover {
            color: #6366f1;
        }

        .ftf-btn-continue {
            background: #6366f1;
            color: #fff;
            border: 0;
            padding: 14px 40px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .ftf-btn-continue:hover {
            background: #4f46e5;
        }
    </style>
@endpush

@section('content')
    <div class="ftf-page-wrap">
        <div class="ftf-container">

            @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="mb-2">Please correct the errors below.</p>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" id="ftfUploadForm">
                @csrf

                <!-- Top Tabs (Exactly as you requested) -->
                <div class="ftf-top-tabs">
                    <button type="button" class="ftf-tab-btn active" data-tab="computer">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        Computer
                    </button>
                    <button type="button" class="ftf-tab-btn" data-tab="link">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                            </path>
                        </svg>
                        Add Link
                    </button>
                    <button type="button" class="ftf-tab-btn" data-tab="other">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z">
                            </path>
                        </svg>
                        Other (Dropbox / Drive)
                    </button>
                </div>

                <!-- COMPUTER PANEL -->
                <div class="ftf-panel active" id="ftf-panel-computer">
                    <div class="ftf-action-btns">
                        <button type="button" class="ftf-btn-pill ftf-btn-orange"
                            onclick="document.getElementById('ftfFileInput').click()">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add files
                        </button>
                        <button type="button" class="ftf-btn-pill ftf-btn-green">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                </path>
                            </svg>
                            Cancel upload
                        </button>
                        <input type="file" name="files[]" id="ftfFileInput" multiple accept="image/*,.psd,.zip" hidden>
                    </div>
                </div>

                <!-- ADD LINK PANEL -->
                <div class="ftf-panel" id="ftf-panel-link">
                    <div class="ftf-link-container">
                        <div id="ftfLinkRows">
                            <div class="ftf-linkrow">
                                <input type="url" name="links[]" class="ftf-input"
                                    placeholder="https://example.com/photo.jpg">
                                <button type="button" class="ftf-btn-outline" onclick="ftfAddLink()">+ Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OTHER PANEL (Dropbox / Drive) -->
                <div class="ftf-panel" id="ftf-panel-other">
                    <div class="ftf-link-container">
                        <p style="font-size:14px;color:#64748b;margin-bottom:15px; text-align: left;">
                            Paste your <b style="color:#0f172a;">Dropbox</b> or <b style="color:#0f172a;">Google Drive</b>
                            share link. Make sure access is set to <b style="color:#0f172a;">"anyone with the link".</b>
                        </p>
                        <div id="ftfOtherRows">
                            <div class="ftf-linkrow">
                                <input type="url" name="links[]" class="ftf-input"
                                    placeholder="https://www.dropbox.com/s/... OR https://drive.google.com/file/d/...">
                                <button type="button" class="ftf-btn-outline" onclick="ftfAddOther()">+ Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILE LIST (Matching Image) -->
                @if(count($photos))
                    <div class="ftf-file-list">
                        @foreach($photos as $p)
                            <div class="ftf-file-item">
                                @if($p['mime'] === 'external')
                                    <div class="ftf-file-thumb-icon">🔗</div>
                                @else
                                    <img class="ftf-file-thumb" src="{{ $p['url'] }}" alt="">
                                @endif

                                <div class="ftf-file-name">{{ $p['name'] }}</div>

                                <div class="ftf-file-size">
                                    @if(!empty($p['size'])) {{ number_format($p['size'] / 1024, 2) }} KB @endif
                                </div>

                                @if(!empty($p['size']) && ($p['size'] / 1024) < 50)
                                    <div class="ftf-warning-box">
                                        ⓘ Note! Low<br>resolution detected
                                    </div>
                                @else
                                    <div style="width:160px;"></div> {{-- Placeholder to keep alignment --}}
                                @endif

                                <button type="button" class="ftf-btn-delete">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Fixed Bottom Bar -->
                <div class="ftf-bottom-bar">
                    <a href="{{ route('client-info.create') }}" class="ftf-btn-back">&lt; Back</a>
                    <button type="submit" class="ftf-btn-continue">Continue &gt;</button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Tab Switching Logic
        document.querySelectorAll('.ftf-tab-btn').forEach(t => {
            t.onclick = () => {
                document.querySelectorAll('.ftf-tab-btn').forEach(x => x.classList.remove('active'));
                document.querySelectorAll('.ftf-panel').forEach(x => x.classList.remove('active'));
                t.classList.add('active');

                const target = t.dataset.tab;
                const panel = document.getElementById('ftf-panel-' + target);
                if (panel) panel.classList.add('active');
            };
        });

        // Dynamic Link Inputs
        function ftfAddLink() {
            const row = document.querySelector('#ftfLinkRows .ftf-linkrow').cloneNode(true);
            row.querySelector('input').value = '';
            row.querySelector('button').outerHTML = '<button type="button" class="ftf-btn-outline" style="color:#ef4444;border-color:#ef4444;" onclick="this.parentElement.remove()">✕</button>';
            document.getElementById('ftfLinkRows').appendChild(row);
        }

        function ftfAddOther() {
            const row = document.querySelector('#ftfOtherRows .ftf-linkrow').cloneNode(true);
            row.querySelector('input').value = '';
            row.querySelector('button').outerHTML = '<button type="button" class="ftf-btn-outline" style="color:#ef4444;border-color:#ef4444;" onclick="this.parentElement.remove()">✕</button>';
            document.getElementById('ftfOtherRows').appendChild(row);
        }
    </script>
@endpush
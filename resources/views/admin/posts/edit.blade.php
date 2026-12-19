@extends('admin.layouts.app')

@section('title', 'Chỉnh sửa bài viết')
@section('page-title', 'Biên tập bài viết')

@section('content')
<div class="post-editor">
    <header class="post-editor__masthead">
        <a href="{{ route('admin.posts.index') }}" class="post-editor__back">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg>
            Thư viện bài viết
        </a>
        <div class="post-editor__heading">
            <div>
                <p>BIÊN TẬP NỘI DUNG</p>
                <h1>{{ Str::limit($post->title, 88) }}</h1>
            </div>
            <span class="post-editor__state {{ $post->status ? 'post-editor__state--live' : '' }}"><i></i>{{ $post->status ? 'Đang hiển thị' : 'Bản nháp' }}</span>
        </div>
        <div class="post-editor__meta">
            <span>Cập nhật lần cuối {{ $post->updated_at->format('d/m/Y, H:i') }}</span>
            <span class="post-editor__dot"></span>
            <span>{{ $post->category?->name ?? 'Chưa phân loại' }}</span>
        </div>
    </header>

    <div class="post-editor__actionbar">
            <div><strong>{{ strtoupper($post->locale) }}</strong><span>ID #{{ $post->id }}</span></div>
            <div>
                <button type="submit" form="post-edit-form" class="post-editor__top-save"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>Lưu thay đổi</button>
            </div>
    </div>

    <form id="post-edit-form" method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="post-editor__form">
        @csrf
        @method('PUT')

        <main class="post-editor__canvas">
            <section class="post-editor__card">
                <header class="post-editor__card-head">
                    <div class="post-editor__card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h14M5 10h9M5 15h14M5 20h10"/></svg></div>
                    <div><h2>Nội dung bài viết</h2><p>Thông tin xuất hiện trực tiếp với hành khách.</p></div>
                </header>

                <div class="post-editor__permalink">
                    <div><span>ĐƯỜNG DẪN BÀI VIẾT</span><small>{{ url('/tin-tuc') }}/</small></div>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug) }}" required maxlength="255" class="@error('slug') post-editor__input--error @enderror" spellcheck="false">
                    @error('slug')<p class="post-editor__error">{{ $message }}</p>@enderror
                </div>

                <div class="post-editor__field">
                    <label for="title">Tiêu đề <em>*</em></label>
                    <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="255" class="@error('title') post-editor__input--error @enderror" autofocus>
                    @error('title')<p class="post-editor__error">{{ $message }}</p>@enderror
                </div>

                <div class="post-editor__field">
                    <label for="summary">Tóm tắt</label>
                    <textarea id="summary" name="summary" rows="3" maxlength="500">{{ old('summary', $post->summary) }}</textarea>
                    <p class="post-editor__hint">Đoạn giới thiệu ngắn hiển thị ở danh sách tin tức.</p>
                </div>

                <div class="post-editor__field post-editor__field--content">
                    <label for="content">Nội dung <em>*</em></label>
                    <div class="post-editor__rich-text @error('content') post-editor__input--error @enderror">
                        <div class="post-editor__toolbar" role="toolbar" aria-label="Công cụ định dạng nội dung">
                            <select id="editor-block" aria-label="Kiểu đoạn văn">
                                <option value="p">Đoạn văn</option>
                                <option value="h2">Tiêu đề lớn</option>
                                <option value="h3">Tiêu đề vừa</option>
                                <option value="blockquote">Trích dẫn</option>
                            </select>
                            <select id="editor-font" aria-label="Phông chữ">
                                <option value="Inter">Inter</option>
                                <option value="Arial">Arial</option>
                                <option value="Georgia">Georgia</option>
                                <option value="Times New Roman">Times New Roman</option>
                                <option value="monospace">Monospace</option>
                            </select>
                            <select id="editor-font-size" aria-label="Cỡ chữ">
                                <option value="2">Nhỏ</option>
                                <option value="3" selected>Vừa</option>
                                <option value="4">Lớn</option>
                                <option value="5">Rất lớn</option>
                            </select>
                            <span></span>
                            <button type="button" data-editor-command="bold" aria-label="In đậm"><b>B</b></button>
                            <button type="button" data-editor-command="italic" aria-label="In nghiêng"><i>I</i></button>
                            <button type="button" data-editor-command="underline" aria-label="Gạch chân"><u>U</u></button>
                            <span></span>
                            <button type="button" data-editor-command="insertUnorderedList" aria-label="Danh sách dấu đầu dòng" title="Danh sách dấu đầu dòng"><svg class="post-editor__list-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="4" cy="6" r="1.25"/><circle cx="4" cy="12" r="1.25"/><circle cx="4" cy="18" r="1.25"/><path d="M9 6h11M9 12h11M9 18h11"/></svg></button>
                            <button type="button" data-editor-command="insertOrderedList" aria-label="Danh sách đánh số" title="Danh sách đánh số"><svg class="post-editor__list-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><text x="1.2" y="8.1">1</text><text x="1.2" y="14.1">2</text><text x="1.2" y="20.1">3</text></svg></button>
                            <button type="button" data-editor-command="createLink" aria-label="Chèn liên kết"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.2 1.2M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.2-1.2"/></svg></button>
                            <select id="editor-image-layout" aria-label="Bố cục ảnh" title="Chọn bố cục trước khi tải ảnh">
                                <option value="single">1 ảnh</option>
                                <option value="pair-portrait">2 ảnh xếp dọc</option>
                                <option value="pair-landscape">2 ảnh xếp ngang</option>
                                <option value="trio-left">3 ảnh · lớn bên trái</option>
                                <option value="trio-top">3 ảnh · lớn phía trên</option>
                                <option value="quad-grid">4 ảnh · lưới vuông</option>
                                <option value="quad-feature">4 ảnh · 1 trên, 3 dưới</option>
                                <option value="five-grid">5 ảnh · 2 trên, 3 dưới</option>
                            </select>
                            <button id="editor-image-button" type="button" aria-label="Chèn ảnh hoặc bộ ảnh" title="Tải ảnh theo bố cục đã chọn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 17 5-5 4 4 3-3 4 4M8 8h.01M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/></svg></button>
                            <button type="button" data-editor-command="removeFormat" aria-label="Xóa định dạng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 6 16 12M14 5h6M5 19h6"/></svg></button>
                            <input id="editor-image-input" type="file" accept="image/png,image/jpeg,image/webp" multiple hidden>
                            <small id="editor-upload-status" class="post-editor__upload-status" aria-live="polite"></small>
                        </div>
                        <div id="content-editor" class="post-editor__editable" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Nội dung bài viết" spellcheck="true">{!! old('content', $post->content) !!}</div>
                        <div id="editor-image-resizer" class="post-editor__image-resizer" hidden>
                            <strong>Kích thước ảnh</strong>
                            <input id="editor-image-width" type="range" min="20" max="100" step="5" value="100" aria-label="Chiều rộng ảnh">
                            <output id="editor-image-width-output">100%</output>
                            <div aria-label="Kích thước nhanh">
                                <button type="button" data-image-width="25">25%</button>
                                <button type="button" data-image-width="50">50%</button>
                                <button type="button" data-image-width="75">75%</button>
                                <button type="button" data-image-width="100">100%</button>
                            </div>
                            <button id="editor-image-remove" type="button" class="post-editor__image-remove">Xóa ảnh</button>
                        </div>
                    </div>
                    <input id="content" type="hidden" name="content" value="{{ old('content', $post->content) }}">
                    <p class="post-editor__hint">Dùng thanh công cụ để chỉnh phông, cỡ chữ, chèn ảnh, danh sách và liên kết.</p>
                    @error('content')<p class="post-editor__error">{{ $message }}</p>@enderror
                </div>
            </section>

            <details class="post-editor__seo" open>
                <summary><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5v14"/></svg>Thiết lập SEO</span><small>Tiêu đề và mô tả tìm kiếm</small></summary>
                <div class="post-editor__seo-content">
                    <div class="post-editor__field">
                        <label for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" maxlength="255" placeholder="Để trống để dùng tiêu đề bài viết">
                    </div>
                    <div class="post-editor__field">
                        <label for="meta_description">Meta description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" maxlength="500" placeholder="Mô tả ngắn hiển thị trên công cụ tìm kiếm">{{ old('meta_description', $post->meta_description) }}</textarea>
                    </div>
                </div>
            </details>
        </main>

        <aside class="post-editor__sidebar">
            <section class="post-editor__side-card post-editor__publish">
                <header><p>XUẤT BẢN</p><h2>Trạng thái bài viết</h2></header>
                <label class="post-editor__switch-row" for="status">
                    <span><b>Hiển thị trên website</b><small>Bài viết có thể được hành khách xem.</small></span>
                    <input id="status" type="checkbox" name="status" value="1" @checked(old('status', $post->status))>
                    <i aria-hidden="true"></i>
                </label>
                <div class="post-editor__field">
                    <label for="published_at">Ngày và giờ xuất bản</label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                </div>
                <button type="submit" class="post-editor__save"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>Lưu thay đổi</button>
                <a href="{{ route('admin.posts.index') }}" class="post-editor__cancel">Hủy và quay lại</a>
            </section>

            <section class="post-editor__side-card">
                <header><p>PHÂN LOẠI</p><h2>Danh mục</h2></header>
                <div class="post-editor__field">
                    <label for="locale">Ngôn ngữ hiển thị <em>*</em></label>
                    <select id="locale" name="locale" required class="@error('locale') post-editor__input--error @enderror">
                        <option value="vi" @selected(old('locale', $post->locale) === 'vi')>Tiếng Việt</option>
                        <option value="en" @selected(old('locale', $post->locale) === 'en')>English</option>
                        <option value="ru" @selected(old('locale', $post->locale) === 'ru')>Русский</option>
                    </select>
                    @error('locale')<p class="post-editor__error">{{ $message }}</p>@enderror
                </div>
                <div class="post-editor__field">
                    <label for="post_category_id">Chọn danh mục <em>*</em></label>
                    <select id="post_category_id" name="post_category_id" required class="@error('post_category_id') post-editor__input--error @enderror">
                        <option value="">Chọn danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('post_category_id', $post->post_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('post_category_id')<p class="post-editor__error">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="post-editor__side-card">
                <header><p>HÌNH ẢNH</p><h2>Ảnh đại diện</h2></header>
                <label class="post-editor__image-picker" for="thumbnail">
                    @if($post->thumbnail)
                        <img id="thumbnail-preview" src="{{ Storage::url($post->thumbnail) }}" alt="Ảnh đại diện hiện tại">
                    @else
                        <span id="thumbnail-placeholder"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 17 5-5 4 4 3-3 4 4M8 8h.01M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/></svg><b>Chọn ảnh mới</b><small>Kéo thả hoặc nhấp để tải lên</small></span>
                    @endif
                    <span class="post-editor__image-overlay">Thay đổi ảnh</span>
                </label>
                <input id="thumbnail" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp" class="sr-only">
                <input id="remove-thumbnail" type="checkbox" name="remove_thumbnail" value="1" class="sr-only">
                <div class="post-editor__image-info"><span id="thumbnail-dimensions">Đang đọc kích thước ảnh...</span><span>Hiển thị trọn ảnh · PNG, JPG, WEBP · tối đa 20 MB</span></div>
                <div class="post-editor__image-actions"><label for="thumbnail">Thay ảnh</label>@if($post->thumbnail)<button id="thumbnail-remove" type="button">Xóa ảnh</button>@endif</div>
                @error('thumbnail')<p class="post-editor__error">{{ $message }}</p>@enderror
            </section>
        </aside>
    </form>
</div>
@endsection

@push('styles')
<style>
    .post-editor{max-width:1200px;margin:0 auto;color:#2c3e36;font-family:Inter,ui-sans-serif,system-ui,sans-serif}.post-editor__masthead{padding:8px 0 29px}.post-editor__back{display:inline-flex;align-items:center;gap:6px;color:#0b7f42;font-size:13px;font-weight:800;text-decoration:none}.post-editor__back:hover{color:#096b39}.post-editor__back svg{width:16px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:2}.post-editor__heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-top:22px}.post-editor__heading p,.post-editor__side-card header p{margin:0 0 8px;color:#0b7f42;font-size:10px;font-weight:800;letter-spacing:.12em}.post-editor__heading h1{max-width:780px;margin:0;color:#062d1c;font-size:clamp(27px,3.5vw,38px);line-height:1.15;letter-spacing:-.04em}.post-editor__state{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;padding:7px 10px;color:#735700;background:#fef3d7;border-radius:999px;font-size:11px;font-weight:800}.post-editor__state i{width:6px;height:6px;background:#fbb116;border-radius:50%}.post-editor__state--live{color:#0a3d23;background:#e8f8ef}.post-editor__state--live i{background:#0b7f42}.post-editor__meta{display:flex;align-items:center;gap:9px;margin-top:13px;color:#8a9c92;font-size:12px}.post-editor__dot{width:3px;height:3px;background:#b6c7bb;border-radius:50%}.post-editor__form{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:24px;align-items:start}.post-editor__canvas{display:grid;gap:20px}.post-editor__card,.post-editor__side-card,.post-editor__seo{background:#fff;border:1px solid #d1ddd5;border-radius:16px;box-shadow:0 4px 16px rgba(11,127,66,.08)}.post-editor__card{padding:30px}.post-editor__card-head{display:flex;align-items:center;gap:12px;padding-bottom:23px;margin-bottom:24px;border-bottom:1px solid #e5ede7}.post-editor__card-icon{display:grid;width:37px;height:37px;place-items:center;color:#0b7f42;background:#e8f8ef;border-radius:10px}.post-editor__card-icon svg,.post-editor__seo summary svg{width:19px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:1.8}.post-editor__card-head h2,.post-editor__side-card h2{margin:0;color:#062d1c;font-size:17px;letter-spacing:-.02em}.post-editor__card-head p{margin:3px 0 0;color:#8a9c92;font-size:12px}.post-editor__field{display:grid;gap:7px;margin-bottom:21px}.post-editor__field:last-child{margin-bottom:0}.post-editor__field>label{color:#2c3e36;font-size:12px;font-weight:800}.post-editor__field em{color:#c53c32;font-style:normal}.post-editor input:not([type=checkbox]),.post-editor textarea,.post-editor select{width:100%;padding:11px 12px;color:#2c3e36;background:#fff;border:1px solid #d1ddd5;border-radius:8px;font:500 14px/1.5 Inter,ui-sans-serif,system-ui,sans-serif;outline:none;transition:border .16s,box-shadow .16s}.post-editor textarea{resize:vertical}.post-editor input:focus,.post-editor textarea:focus,.post-editor select:focus{border-color:#0b7f42;box-shadow:0 0 0 3px rgba(11,127,66,.13)}.post-editor__field--content textarea{min-height:360px;line-height:1.7}.post-editor__hint{margin:0;color:#8a9c92;font-size:11px;line-height:1.45}.post-editor__error{margin:0;color:#b33a32;font-size:11px;font-weight:700}.post-editor .post-editor__input--error{border-color:#c53c32}.post-editor__seo{overflow:hidden}.post-editor__seo summary{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 23px;color:#062d1c;cursor:pointer;list-style:none}.post-editor__seo summary::-webkit-details-marker{display:none}.post-editor__seo summary span{display:inline-flex;align-items:center;gap:9px;font-size:14px;font-weight:800}.post-editor__seo summary small{color:#8a9c92;font-size:11px}.post-editor__seo[open] summary{border-bottom:1px solid #e5ede7}.post-editor__seo-content{display:grid;gap:1px;padding:22px 23px}.post-editor__sidebar{display:grid;gap:16px;position:sticky;top:101px}.post-editor__side-card{padding:21px}.post-editor__side-card header{margin-bottom:18px}.post-editor__side-card header p{margin-bottom:5px}.post-editor__publish{border-color:#b9d8c2}.post-editor__switch-row{display:grid;grid-template-columns:1fr 38px;gap:12px;align-items:center;padding:13px;margin-bottom:18px;background:#f8fdf9;border-radius:10px;cursor:pointer}.post-editor__switch-row span{display:grid;gap:3px}.post-editor__switch-row b{color:#062d1c;font-size:12px}.post-editor__switch-row small{color:#8a9c92;font-size:11px;line-height:1.35}.post-editor__switch-row input{position:absolute;opacity:0}.post-editor__switch-row i{position:relative;width:38px;height:22px;background:#cbd9cf;border-radius:999px;transition:background .18s}.post-editor__switch-row i::after{position:absolute;top:3px;left:3px;width:16px;height:16px;background:#fff;border-radius:50%;box-shadow:0 1px 3px rgba(0,0,0,.2);content:"";transition:transform .18s}.post-editor__switch-row input:checked+i{background:#0b7f42}.post-editor__switch-row input:checked+i::after{transform:translateX(16px)}.post-editor__save{display:flex;width:100%;align-items:center;justify-content:center;gap:8px;padding:12px;color:#fff;background:#0b7f42;border:0;border-radius:8px;font:800 13px Inter,ui-sans-serif,system-ui,sans-serif;cursor:pointer;transition:background .16s,transform .16s}.post-editor__save:hover{background:#096b39;transform:translateY(-1px)}.post-editor__save svg{width:17px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:2.2}.post-editor__cancel{display:block;margin-top:12px;color:#5a6c62;font-size:12px;font-weight:700;text-align:center;text-decoration:none}.post-editor__cancel:hover{color:#0b7f42}.post-editor__image-picker{position:relative;display:grid;min-height:164px;overflow:hidden;place-items:center;color:#0b7f42;background:#f8fdf9;border:1px dashed #abcab4;border-radius:10px;cursor:pointer}.post-editor__image-picker img{width:100%;height:164px;object-fit:cover}.post-editor__image-picker>span:not(.post-editor__image-overlay){display:grid;justify-items:center;gap:8px;color:#5a6c62;font-size:12px}.post-editor__image-picker>span svg{width:26px;color:#0b7f42;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:1.6}.post-editor__image-overlay{position:absolute;inset:auto 9px 9px;padding:7px;color:#fff;background:rgba(6,45,28,.82);border-radius:6px;font-size:11px;font-weight:800;text-align:center;opacity:0;transition:opacity .16s}.post-editor__image-picker:hover .post-editor__image-overlay,.post-editor__image-picker:focus-within .post-editor__image-overlay{opacity:1}@media(max-width:900px){.post-editor__form{grid-template-columns:1fr}.post-editor__sidebar{position:static;grid-template-columns:repeat(2,minmax(0,1fr));align-items:start}.post-editor__publish{grid-row:span 2}}@media(max-width:660px){.post-editor__masthead{padding-bottom:23px}.post-editor__heading{align-items:start;flex-direction:column;margin-top:18px}.post-editor__meta{flex-wrap:wrap}.post-editor__form{gap:16px}.post-editor__card{padding:20px}.post-editor__sidebar{grid-template-columns:1fr}.post-editor__publish{grid-row:auto}.post-editor__seo summary{align-items:start;flex-direction:column}.post-editor__seo-content{padding:19px}.post-editor__field--content textarea{min-height:280px}}
    .post-editor__rich-text{overflow:hidden;background:#fff;border:1px solid #d1ddd5;border-radius:8px;transition:border .16s,box-shadow .16s}.post-editor__rich-text:focus-within{border-color:#0b7f42;box-shadow:0 0 0 3px rgba(11,127,66,.13)}.post-editor__rich-text.post-editor__input--error{border-color:#c53c32}.post-editor__toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:3px;padding:7px 8px;background:#f8fdf9;border-bottom:1px solid #d1ddd5}.post-editor__toolbar select{width:auto;min-width:112px;padding:5px 25px 5px 7px;border:0;border-radius:5px;background:transparent;font-size:11px;font-weight:700;box-shadow:none}.post-editor__toolbar select:focus{box-shadow:0 0 0 2px rgba(11,127,66,.18)}.post-editor__toolbar>span{width:1px;height:21px;margin:0 4px;background:#d1ddd5}.post-editor__toolbar button{display:grid;width:28px;height:28px;place-items:center;color:#365145;background:transparent;border:0;border-radius:5px;font:700 13px Inter,ui-sans-serif,system-ui,sans-serif;cursor:pointer}.post-editor__toolbar button:hover,.post-editor__toolbar button:focus-visible{color:#0b7f42;background:#e8f8ef;outline:0}.post-editor__toolbar svg{width:15px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:1.8}.post-editor__editable{min-height:360px;padding:14px 13px;color:#2c3e36;outline:none;font:500 14px/1.7 Inter,ui-sans-serif,system-ui,sans-serif}.post-editor__editable:empty:before{color:#8a9c92;content:'Bắt đầu viết nội dung bài viết...';pointer-events:none}.post-editor__editable h2,.post-editor__editable h3{margin:1.2em 0 .5em;color:#062d1c;line-height:1.25}.post-editor__editable h2{font-size:23px}.post-editor__editable h3{font-size:18px}.post-editor__editable p{margin:.6em 0}.post-editor__editable ul,.post-editor__editable ol{padding-left:24px;margin:.7em 0}.post-editor__editable blockquote{padding:8px 14px;margin:1em 0;color:#365145;background:#f8fdf9;border-left:3px solid #fbb116}.post-editor__editable a{color:#0b7f42;text-decoration:underline}
</style>
@endpush

@push('styles')
<style>
    .post-editor__editable .article-gallery{display:grid!important;gap:8px;width:100%;margin:20px 0}.post-editor__editable .article-gallery figure{min-width:0;overflow:hidden;margin:0;background:#e8efe9;border-radius:9px}.post-editor__editable .article-gallery img{display:block;width:100%!important;height:100%;margin:0;object-fit:cover;border-radius:0;cursor:pointer}.post-editor__editable .article-gallery--pair-portrait{grid-template-columns:minmax(0,1fr)!important}.post-editor__editable .article-gallery--pair-portrait figure{aspect-ratio:2/1}.post-editor__editable .article-gallery--pair-landscape{grid-template-columns:repeat(2,minmax(0,1fr))!important}.post-editor__editable .article-gallery--pair-landscape figure{aspect-ratio:4/3}.post-editor__editable .article-gallery--trio-left{grid-template-columns:1.05fr .95fr;grid-template-rows:repeat(2,155px)}.post-editor__editable .article-gallery--trio-left figure:first-child{grid-row:1/3}.post-editor__editable .article-gallery--trio-top{grid-template-columns:repeat(2,1fr)}.post-editor__editable .article-gallery--trio-top figure:first-child{grid-column:1/3;aspect-ratio:2/1}.post-editor__editable .article-gallery--trio-top figure:not(:first-child){aspect-ratio:1/1}.post-editor__editable .article-gallery--quad-grid{grid-template-columns:repeat(2,1fr)}.post-editor__editable .article-gallery--quad-grid figure{aspect-ratio:1/1}.post-editor__editable .article-gallery--quad-feature{grid-template-columns:repeat(3,1fr)}.post-editor__editable .article-gallery--quad-feature figure:first-child{grid-column:1/4;aspect-ratio:2/1}.post-editor__editable .article-gallery--quad-feature figure:not(:first-child){aspect-ratio:1/1}.post-editor__editable .article-gallery--five-grid{grid-template-columns:repeat(6,1fr)}.post-editor__editable .article-gallery--five-grid figure:nth-child(-n+2){grid-column:span 3;aspect-ratio:4/3}.post-editor__editable .article-gallery--five-grid figure:nth-child(n+3){grid-column:span 2;aspect-ratio:1/1}@media(max-width:540px){.post-editor__editable .article-gallery{gap:5px}.post-editor__editable .article-gallery--trio-left{grid-template-rows:repeat(2,110px)}}
</style>
@endpush

@push('styles')
<style>
    .post-editor__form{grid-template-columns:minmax(0,1fr) 350px}.post-editor__actionbar{position:sticky;top:77px;z-index:9;display:flex;align-items:center;justify-content:space-between;gap:18px;margin-top:22px;padding:12px 14px;background:rgba(255,255,255,.94);border:1px solid #cfddd3;border-radius:13px;box-shadow:0 10px 25px rgba(6,45,28,.1);backdrop-filter:blur(12px)}.post-editor__actionbar>div{display:flex;align-items:center;gap:9px}.post-editor__actionbar>div:first-child strong{display:grid;min-width:34px;height:28px;place-items:center;color:#fff;background:#062d1c;border-radius:7px;font-size:10px}.post-editor__actionbar>div:first-child span{color:#819188;font-size:11px;font-weight:700}.post-editor__preview,.post-editor__top-save{display:inline-flex;min-height:40px;align-items:center;justify-content:center;gap:7px;padding:0 13px;border-radius:8px;font-size:11px;font-weight:800;text-decoration:none}.post-editor__preview{color:#365145;background:#fff;border:1px solid #cadbd0}.post-editor__top-save{color:#fff;background:#0b7f42;border:1px solid #0b7f42;cursor:pointer}.post-editor__preview svg,.post-editor__top-save svg{width:15px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:2}.post-editor__permalink{display:grid;gap:8px;padding:14px 15px;margin-bottom:23px;background:#f7faf8;border:1px solid #e0e9e2;border-radius:10px}.post-editor__permalink>div{display:flex;align-items:center;justify-content:space-between;gap:12px}.post-editor__permalink span{color:#0b7f42;font-size:9px;font-weight:900;letter-spacing:.1em}.post-editor__permalink small{overflow:hidden;color:#8a9c92;font-size:9px;text-overflow:ellipsis;white-space:nowrap}.post-editor__permalink input{width:100%;padding:9px 10px;color:#365145;background:#fff;border:1px solid #d1ddd5;border-radius:7px;font:600 11px/1.4 ui-monospace,SFMono-Regular,Consolas,monospace;outline:0}.post-editor__permalink input:focus{border-color:#0b7f42;box-shadow:0 0 0 3px rgba(11,127,66,.12)}.post-editor__image-picker{aspect-ratio:5/4;min-height:0;background:#edf3ee}.post-editor__image-picker img{width:100%;height:100%;object-fit:contain}.post-editor__image-picker #thumbnail-placeholder small{display:block;margin-top:5px;color:#8a9c92;font-size:9px;font-weight:600}.post-editor__image-info{display:grid;gap:4px;margin-top:11px;color:#819188;font-size:9px;line-height:1.45}.post-editor__image-info span:first-child{color:#365145;font-weight:800}.post-editor__image-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:13px}.post-editor__image-actions label,.post-editor__image-actions button{display:grid;min-height:38px;place-items:center;border-radius:8px;font-size:10px;font-weight:800;cursor:pointer}.post-editor__image-actions label{color:#0b7f42;background:#eaf6ed;border:1px solid #c8dfce}.post-editor__image-actions button{color:#a23830;background:#fff5f3;border:1px solid #edd1cc}.post-editor__editable img{display:block;max-width:100%;height:auto;margin:18px auto;border-radius:9px}.post-editor__editable figure{max-width:100%;margin:20px 0}.post-editor__editable figcaption{margin-top:7px;color:#7b8d82;font-size:11px;text-align:center}.post-editor__save,.post-editor__top-save{transition:background .16s,opacity .16s}.post-editor__save:disabled,.post-editor__top-save:disabled{opacity:.6;cursor:wait}@media(max-width:1050px){.post-editor__form{grid-template-columns:minmax(0,1fr) 300px}}@media(max-width:850px){.post-editor__form{grid-template-columns:1fr}.post-editor__sidebar{position:static}.post-editor__actionbar{top:72px}}@media(max-width:620px){.post-editor__actionbar{align-items:stretch;flex-direction:column}.post-editor__actionbar>div:last-child{display:grid;grid-template-columns:1fr 1fr}.post-editor__preview,.post-editor__top-save{padding:0 9px}.post-editor__permalink>div{align-items:flex-start;flex-direction:column}.post-editor__permalink small{max-width:100%}}
</style>
@endpush

@push('styles')
<style>.post-editor__actionbar{margin:-10px 0 24px}</style>
@endpush

@push('styles')
<style>
    .post-editor__toolbar #editor-font{min-width:105px}.post-editor__toolbar #editor-font-size{min-width:76px}.post-editor__toolbar #editor-image-layout{max-width:150px}.post-editor__toolbar .post-editor__list-icon{width:17px;height:17px}.post-editor__toolbar .post-editor__list-icon circle{fill:currentColor;stroke:none}.post-editor__toolbar .post-editor__list-icon text{fill:currentColor;stroke:none;font:700 7px Inter,Arial,sans-serif}.post-editor__editable ul{list-style:disc outside}.post-editor__editable ol{list-style:decimal outside}.post-editor__editable li{display:list-item;margin:.25em 0}.post-editor__upload-status{margin-left:auto;padding:0 5px;color:#0b7f42;font-size:10px;font-weight:800}.post-editor__upload-status.is-error{color:#b42318}.post-editor__editable img{display:block;max-width:100%;height:auto;margin:18px auto;border-radius:9px;cursor:pointer}.post-editor__editable img.is-selected{outline:3px solid rgba(11,127,66,.3);outline-offset:3px}.post-editor__image-resizer{display:flex;align-items:center;flex-wrap:wrap;gap:8px;padding:9px 11px;background:#f1f8f3;border-top:1px solid #d1ddd5}.post-editor__image-resizer[hidden]{display:none}.post-editor__image-resizer strong{color:#294b39;font-size:10px}.post-editor__image-resizer input{width:130px;accent-color:#0b7f42}.post-editor__image-resizer output{min-width:35px;color:#0b7f42;font-size:10px;font-weight:900}.post-editor__image-resizer>div{display:flex;gap:3px}.post-editor__image-resizer button{min-height:26px;padding:0 7px;color:#365145;background:#fff;border:1px solid #cbdcd1;border-radius:5px;font-size:9px;font-weight:800;cursor:pointer}.post-editor__image-resizer button:hover{color:#087841;border-color:#87b99b}.post-editor__image-resizer .post-editor__image-remove{margin-left:auto;color:#a12b23;border-color:#e5bbb7}.post-editor__editable font[face="Georgia"],.post-editor__editable font[face="Times New Roman"]{line-height:1.75}@media(max-width:640px){.post-editor__toolbar #editor-font{min-width:88px}.post-editor__toolbar #editor-image-layout{max-width:124px}.post-editor__upload-status{width:100%;margin:3px 5px 0}.post-editor__image-resizer input{width:100px}.post-editor__image-resizer .post-editor__image-remove{margin-left:0}}
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const input = document.getElementById('thumbnail');
        const picker = document.querySelector('.post-editor__image-picker');
        const removeInput = document.getElementById('remove-thumbnail');
        const removeButton = document.getElementById('thumbnail-remove');
        const dimensions = document.getElementById('thumbnail-dimensions');
        if (!input || !picker) return;

        const showDimensions = (image, file = null) => {
            const update = () => {
                const size = file ? ` · ${(file.size / 1024 / 1024).toFixed(2)} MB` : '';
                dimensions.textContent = `${image.naturalWidth} × ${image.naturalHeight}px${size}`;
            };
            image.complete ? update() : image.addEventListener('load', update, { once: true });
        };
        const currentImage = picker.querySelector('img');
        if (currentImage) showDimensions(currentImage);

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (!file) return;
            removeInput.checked = false;
            const image = document.createElement('img');
            image.id = 'thumbnail-preview';
            image.alt = 'Ảnh đại diện xem trước';
            image.src = URL.createObjectURL(file);
            picker.querySelector('#thumbnail-preview, #thumbnail-placeholder')?.remove();
            picker.prepend(image);
            showDimensions(image, file);
        });

        removeButton?.addEventListener('click', () => {
            removeInput.checked = true;
            input.value = '';
            picker.querySelector('img')?.remove();
            if (!picker.querySelector('#thumbnail-placeholder')) {
                picker.insertAdjacentHTML('afterbegin', '<span id="thumbnail-placeholder"><b>Ảnh sẽ được xóa khi lưu</b><small>Chọn ảnh mới nếu muốn thay thế</small></span>');
            }
            dimensions.textContent = 'Không có ảnh đại diện';
            removeButton.disabled = true;
        });
    })();
</script>
@endpush

@push('scripts')
<script>
    (() => {
        const form = document.querySelector('.post-editor__form');
        const editor = document.getElementById('content-editor');
        const source = document.getElementById('content');
        const block = document.getElementById('editor-block');
        const font = document.getElementById('editor-font');
        const fontSize = document.getElementById('editor-font-size');
        const imageLayout = document.getElementById('editor-image-layout');
        const imageButton = document.getElementById('editor-image-button');
        const imageInput = document.getElementById('editor-image-input');
        const uploadStatus = document.getElementById('editor-upload-status');
        const imageResizer = document.getElementById('editor-image-resizer');
        const imageWidth = document.getElementById('editor-image-width');
        const imageWidthOutput = document.getElementById('editor-image-width-output');
        const imageRemove = document.getElementById('editor-image-remove');
        if (!form || !editor || !source || !block || !font || !fontSize || !imageLayout || !imageButton || !imageInput || !uploadStatus || !imageResizer || !imageWidth || !imageWidthOutput || !imageRemove) return;

        const sync = () => { source.value = editor.innerHTML.trim(); };
        let savedRange = null;
        const saveSelection = () => {
            const selection = window.getSelection();
            if (!selection?.rangeCount) return;
            const range = selection.getRangeAt(0);
            if (editor.contains(range.startContainer) && editor.contains(range.endContainer)) {
                savedRange = range.cloneRange();
            }
        };
        const restoreSelection = () => {
            // Focusing first may collapse the browser selection; restore it afterwards.
            editor.focus();
            if (!savedRange || !editor.contains(savedRange.startContainer) || !editor.contains(savedRange.endContainer)) return;
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(savedRange);
        };
        editor.addEventListener('input', sync);
        document.addEventListener('selectionchange', () => {
            if (document.activeElement === editor) saveSelection();
        });
        // Capture before a select/button takes focus away from the editable text.
        editor.closest('.post-editor__rich-text').querySelector('.post-editor__toolbar')
            .addEventListener('pointerdown', saveSelection, true);

        let selectedImage = null;
        const selectImage = (image) => {
            selectedImage?.classList.remove('is-selected');
            selectedImage = image;
            selectedImage.classList.add('is-selected');
            const width = Math.min(100, Math.max(20, parseInt(selectedImage.style.width, 10) || 100));
            imageWidth.value = width;
            imageWidthOutput.value = `${width}%`;
            imageResizer.hidden = false;
        };
        const closeImageResizer = () => {
            selectedImage?.classList.remove('is-selected');
            selectedImage = null;
            imageResizer.hidden = true;
        };
        const resizeImage = (width) => {
            if (!selectedImage) return;
            const percentage = Math.min(100, Math.max(20, Number(width)));
            selectedImage.style.width = `${percentage}%`;
            selectedImage.removeAttribute('width');
            selectedImage.removeAttribute('height');
            imageWidth.value = percentage;
            imageWidthOutput.value = `${percentage}%`;
            sync();
        };
        editor.addEventListener('click', (event) => {
            if (event.target instanceof HTMLImageElement) {
                if (event.target.closest('.article-gallery')) {
                    closeImageResizer();
                    uploadStatus.textContent = 'Ảnh thuộc bộ ảnh và tự căn theo bố cục.';
                } else {
                    selectImage(event.target);
                }
            } else {
                closeImageResizer();
            }
        });
        imageWidth.addEventListener('input', () => resizeImage(imageWidth.value));
        imageResizer.querySelectorAll('[data-image-width]').forEach((button) => {
            button.addEventListener('click', () => resizeImage(button.dataset.imageWidth));
        });
        imageRemove.addEventListener('click', () => {
            if (!selectedImage) return;
            selectedImage.remove();
            closeImageResizer();
            sync();
            editor.focus();
        });

        document.querySelectorAll('[data-editor-command]').forEach((button) => {
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => {
                const command = button.dataset.editorCommand;
                restoreSelection();
                if (command === 'createLink') {
                    const url = window.prompt('Dán liên kết (https://...)');
                    if (!url) return;
                    document.execCommand(command, false, url);
                } else {
                    document.execCommand(command, false, null);
                }
                editor.focus();
                saveSelection();
                sync();
            });
        });

        block.addEventListener('change', () => {
            restoreSelection();
            document.execCommand('formatBlock', false, block.value);
            editor.focus();
            saveSelection();
            sync();
        });

        font.addEventListener('change', () => {
            restoreSelection();
            document.execCommand('fontName', false, font.value);
            editor.focus();
            saveSelection();
            sync();
        });

        fontSize.addEventListener('change', () => {
            restoreSelection();
            document.execCommand('fontSize', false, fontSize.value);
            editor.focus();
            saveSelection();
            sync();
        });

        imageButton.addEventListener('mousedown', () => saveSelection());
        imageButton.addEventListener('click', () => imageInput.click());
        imageInput.addEventListener('change', async () => {
            const files = Array.from(imageInput.files);
            if (!files.length) return;

            const layout = imageLayout.value;
            const expectedCounts = {single: 1, 'pair-portrait': 2, 'pair-landscape': 2, 'trio-left': 3, 'trio-top': 3, 'quad-grid': 4, 'quad-feature': 4, 'five-grid': 5};
            const expectedCount = expectedCounts[layout];
            if (files.length !== expectedCount) {
                uploadStatus.classList.add('is-error');
                uploadStatus.textContent = `Bố cục này cần đúng ${expectedCount} ảnh.`;
                imageInput.value = '';
                return;
            }

            uploadStatus.classList.remove('is-error');
            uploadStatus.textContent = `Đang tải ${files.length} ảnh...`;
            imageButton.disabled = true;

            try {
                const uploads = await Promise.all(files.map(async (file) => {
                    const body = new FormData();
                    body.append('image', file);
                    const response = await fetch(@json(route('admin.posts.images.store')), {
                        method: 'POST',
                        headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token())},
                        body,
                    });
                    if (!response.ok) throw new Error('upload_failed');
                    return {file, result: await response.json()};
                }));

                if (layout === 'single') {
                    const [{file, result}] = uploads;
                    const alt = window.prompt('Mô tả ngắn cho ảnh', file.name.replace(/\.[^.]+$/, '')) || '';
                    restoreSelection();
                    document.execCommand('insertImage', false, result.url);
                    const insertedImage = Array.from(editor.querySelectorAll('img')).find((image) => image.getAttribute('src') === result.url);
                    if (insertedImage) {
                        insertedImage.alt = alt;
                        insertedImage.style.width = '100%';
                        selectImage(insertedImage);
                    }
                } else {
                    const gallery = document.createElement('div');
                    gallery.className = `article-gallery article-gallery--${layout}`;
                    gallery.style.display = 'grid';
                    if (layout === 'pair-landscape') gallery.style.gridTemplateColumns = 'repeat(2, minmax(0, 1fr))';
                    if (layout === 'pair-portrait') gallery.style.gridTemplateColumns = 'minmax(0, 1fr)';
                    uploads.forEach(({file, result}) => {
                        const figure = document.createElement('figure');
                        const image = document.createElement('img');
                        image.src = result.url;
                        image.alt = file.name.replace(/\.[^.]+$/, '');
                        figure.append(image);
                        gallery.append(figure);
                    });

                    restoreSelection();
                    const selection = window.getSelection();
                    const range = selection?.rangeCount ? selection.getRangeAt(0) : null;
                    const rangeNode = range?.commonAncestorContainer;
                    const rangeElement = rangeNode?.nodeType === Node.ELEMENT_NODE ? rangeNode : rangeNode?.parentElement;
                    const currentBlock = rangeElement?.closest('p,h2,h3,blockquote,ul,ol');
                    if (currentBlock && editor.contains(currentBlock)) {
                        currentBlock.insertAdjacentElement('afterend', gallery);
                    } else {
                        editor.append(gallery);
                    }
                    const spacer = document.createElement('p');
                    spacer.innerHTML = '<br>';
                    gallery.insertAdjacentElement('afterend', spacer);
                    closeImageResizer();
                }
                editor.focus();
                saveSelection();
                sync();
                uploadStatus.textContent = `Đã chèn ${files.length} ảnh`;
            } catch (error) {
                uploadStatus.classList.add('is-error');
                uploadStatus.textContent = 'Không thể tải ảnh. Vui lòng thử lại.';
            } finally {
                imageButton.disabled = false;
                imageInput.value = '';
            }
        });

        form.addEventListener('submit', (event) => {
            sync();
            if (!editor.textContent.trim()) {
                event.preventDefault();
                editor.focus();
                editor.closest('.post-editor__rich-text').classList.add('post-editor__input--error');
                return;
            }
            document.querySelectorAll('.post-editor__save,.post-editor__top-save').forEach((button) => {
                button.disabled = true;
                button.textContent = 'Đang lưu...';
            });
        });
    })();
</script>
@endpush

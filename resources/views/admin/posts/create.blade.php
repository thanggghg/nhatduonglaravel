@extends('admin.layouts.app')

@section('title', 'Thêm bài viết')
@section('page-title', 'Tạo bài viết')

@section('content')
<div class="post-create">
    <header class="post-create__masthead">
        <a href="{{ route('admin.posts.index') }}" class="post-create__back">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg>
            Thư viện bài viết
        </a>
        <div class="post-create__heading">
            <div><p>NỘI DUNG MỚI</p><h1>Tạo một bài viết rõ ràng, hữu ích.</h1></div>
            <span class="post-create__state"><i></i>Chưa lưu</span>
        </div>
        <p class="post-create__intro">Soạn nội dung, chọn ảnh đại diện và thiết lập thời gian xuất bản trong cùng một màn hình.</p>
    </header>

    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="post-create__form">
        @csrf
        <main class="post-create__canvas">
            <section class="post-create__card">
                <header class="post-create__card-head">
                    <div class="post-create__card-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h14M5 10h9M5 15h14M5 20h10"/></svg></div>
                    <div><h2>Nội dung bài viết</h2><p>Thông tin xuất hiện trực tiếp với hành khách.</p></div>
                </header>

                <div class="post-create__field">
                    <label for="title">Tiêu đề <em>*</em></label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required maxlength="255" class="@error('title') is-error @enderror" placeholder="Nhập tiêu đề bài viết" autofocus>
                    <div class="post-create__field-meta"><span>Ngắn gọn, cụ thể và dễ hiểu.</span><output data-count-for="title">0/255</output></div>
                    @error('title')<p class="post-create__error">{{ $message }}</p>@enderror
                </div>

                <div class="post-create__field">
                    <label for="summary">Tóm tắt</label>
                    <textarea id="summary" name="summary" rows="3" maxlength="500" placeholder="Mô tả ngắn để hành khách biết bài viết nói về điều gì">{{ old('summary') }}</textarea>
                    <div class="post-create__field-meta"><span>Hiển thị tại danh sách tin tức.</span><output data-count-for="summary">0/500</output></div>
                </div>

                <div class="post-create__field">
                    <label for="content-editor">Nội dung <em>*</em></label>
                    <div class="post-create__rich-text @error('content') is-error @enderror">
                        <div class="post-create__toolbar" role="toolbar" aria-label="Công cụ định dạng nội dung">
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
                            <button type="button" data-editor-command="insertUnorderedList" aria-label="Danh sách dấu đầu dòng" title="Danh sách dấu đầu dòng"><svg class="post-create__list-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="4" cy="6" r="1.25"/><circle cx="4" cy="12" r="1.25"/><circle cx="4" cy="18" r="1.25"/><path d="M9 6h11M9 12h11M9 18h11"/></svg></button>
                            <button type="button" data-editor-command="insertOrderedList" aria-label="Danh sách đánh số" title="Danh sách đánh số"><svg class="post-create__list-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><text x="1.2" y="8.1">1</text><text x="1.2" y="14.1">2</text><text x="1.2" y="20.1">3</text></svg></button>
                            <button type="button" data-editor-command="createLink" aria-label="Chèn liên kết"><svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.2 1.2M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.2-1.2"/></svg></button>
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
                            <button type="button" data-editor-command="removeFormat" aria-label="Xóa định dạng"><svg viewBox="0 0 24 24"><path d="m4 6 16 12M14 5h6M5 19h6"/></svg></button>
                            <input id="editor-image-input" type="file" accept="image/png,image/jpeg,image/webp" multiple hidden>
                            <small id="editor-upload-status" class="post-create__upload-status" aria-live="polite"></small>
                        </div>
                        <div id="content-editor" class="post-create__editable" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Nội dung bài viết" spellcheck="true">{!! old('content') !!}</div>
                        <div id="editor-image-resizer" class="post-create__image-resizer" hidden>
                            <strong>Kích thước ảnh</strong>
                            <input id="editor-image-width" type="range" min="20" max="100" step="5" value="100" aria-label="Chiều rộng ảnh">
                            <output id="editor-image-width-output">100%</output>
                            <div aria-label="Kích thước nhanh">
                                <button type="button" data-image-width="25">25%</button>
                                <button type="button" data-image-width="50">50%</button>
                                <button type="button" data-image-width="75">75%</button>
                                <button type="button" data-image-width="100">100%</button>
                            </div>
                            <button id="editor-image-remove" type="button" class="post-create__image-remove">Xóa ảnh</button>
                        </div>
                    </div>
                    <input id="content" type="hidden" name="content" value="{{ old('content') }}">
                    <p class="post-create__hint">Dùng thanh công cụ để chỉnh phông, cỡ chữ, chèn ảnh, danh sách và liên kết.</p>
                    @error('content')<p class="post-create__error">{{ $message }}</p>@enderror
                </div>
            </section>

            <details class="post-create__seo">
                <summary><span><svg viewBox="0 0 24 24"><path d="M10.5 18.5a8 8 0 1 1 5.7-2.4L21 21"/></svg>Thiết lập SEO</span><small>Không bắt buộc</small></summary>
                <div class="post-create__seo-content">
                    <div class="post-create__field"><label for="meta_title">Meta title</label><input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title') }}" maxlength="255" placeholder="Để trống để dùng tiêu đề bài viết"></div>
                    <div class="post-create__field"><label for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" rows="3" maxlength="500" placeholder="Mô tả ngắn hiển thị trên công cụ tìm kiếm">{{ old('meta_description') }}</textarea></div>
                </div>
            </details>
        </main>

        <aside class="post-create__sidebar">
            <section class="post-create__side-card post-create__publish">
                <header><p>XUẤT BẢN</p><h2>Trạng thái bài viết</h2></header>
                <label class="post-create__switch-row" for="status">
                    <span><b>Hiển thị trên website</b><small>Tắt để lưu bài viết ở dạng bản nháp.</small></span>
                    <input id="status" type="checkbox" name="status" value="1" @checked(old('status', true))>
                    <i aria-hidden="true"></i>
                </label>
                <div class="post-create__field"><label for="published_at">Ngày và giờ xuất bản</label><input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"></div>
                <button type="submit" class="post-create__save"><svg viewBox="0 0 24 24"><path d="M5 12.5 9.5 17 19 7.5"/></svg>Đăng bài viết</button>
                <a href="{{ route('admin.posts.index') }}" class="post-create__cancel">Hủy và quay lại</a>
            </section>

            <section class="post-create__side-card">
                <header><p>PHÂN LOẠI</p><h2>Thông tin hiển thị</h2></header>
                <div class="post-create__field">
                    <label for="locale">Ngôn ngữ <em>*</em></label>
                    <select id="locale" name="locale" required class="@error('locale') is-error @enderror">
                        <option value="vi" @selected(old('locale', 'vi') === 'vi')>Tiếng Việt</option>
                        <option value="en" @selected(old('locale') === 'en')>English</option>
                        <option value="ru" @selected(old('locale') === 'ru')>Русский</option>
                    </select>
                    @error('locale')<p class="post-create__error">{{ $message }}</p>@enderror
                </div>
                <div class="post-create__field">
                    <label for="post_category_id">Danh mục <em>*</em></label>
                    <select id="post_category_id" name="post_category_id" required class="@error('post_category_id') is-error @enderror">
                        <option value="">Chọn danh mục</option>
                        @foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('post_category_id') == $category->id)>{{ $category->name }}</option>@endforeach
                    </select>
                    @error('post_category_id')<p class="post-create__error">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="post-create__side-card">
                <header><p>HÌNH ẢNH</p><h2>Ảnh đại diện</h2></header>
                <label class="post-create__image-picker" for="thumbnail">
                    <span id="thumbnail-placeholder"><svg viewBox="0 0 24 24"><path d="m4 17 5-5 4 4 3-3 4 4M8 8h.01M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/></svg><b>Chọn ảnh đại diện</b><small>Nhấp để tải ảnh lên</small></span>
                    <span class="post-create__image-overlay">Thay đổi ảnh</span>
                </label>
                <input id="thumbnail" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp" class="sr-only">
                <p class="post-create__hint">Tỷ lệ khuyến nghị 16:9. PNG, JPG hoặc WEBP, tối đa 20 MB.</p>
                @error('thumbnail')<p class="post-create__error">{{ $message }}</p>@enderror
            </section>
        </aside>
    </form>
</div>
@endsection

@push('styles')
<style>
    .post-create{max-width:1200px;margin:0 auto;color:#2c3e36;font-family:Inter,ui-sans-serif,system-ui,sans-serif}.post-create__masthead{padding:8px 0 29px}.post-create__back{display:inline-flex;align-items:center;gap:6px;color:#0b7f42;font-size:13px;font-weight:800;text-decoration:none}.post-create__back svg{width:16px;fill:none;stroke:currentColor;stroke-width:2}.post-create__heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-top:22px}.post-create__heading p,.post-create__side-card header p{margin:0 0 8px;color:#0b7f42;font-size:10px;font-weight:800;letter-spacing:.12em}.post-create__heading h1{margin:0;color:#062d1c;font-size:clamp(28px,3.5vw,39px);line-height:1.12;letter-spacing:-.045em}.post-create__intro{max-width:720px;margin:12px 0 0;color:#718278;font-size:13px;line-height:1.6}.post-create__state{display:inline-flex;align-items:center;gap:7px;flex:none;padding:7px 10px;color:#735700;background:#fef3d7;border-radius:999px;font-size:11px;font-weight:800}.post-create__state i{width:6px;height:6px;background:#fbb116;border-radius:50%}.post-create__form{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:24px;align-items:start}.post-create__canvas{display:grid;gap:20px}.post-create__card,.post-create__side-card,.post-create__seo{background:#fff;border:1px solid #d1ddd5;border-radius:16px;box-shadow:0 4px 16px rgba(11,127,66,.07)}.post-create__card{padding:30px}.post-create__card-head{display:flex;align-items:center;gap:12px;padding-bottom:22px;margin-bottom:24px;border-bottom:1px solid #e5ede7}.post-create__card-icon{display:grid;width:38px;height:38px;place-items:center;color:#0b7f42;background:#e8f8ef;border-radius:10px}.post-create__card-icon svg{width:19px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-width:1.8}.post-create h2{margin:0;color:#062d1c;font-size:17px;font-weight:800}.post-create__card-head p{margin:4px 0 0;color:#819188;font-size:12px}.post-create__field{display:grid;gap:7px;margin-bottom:21px}.post-create__field:last-child{margin-bottom:0}.post-create__field label{color:#365145;font-size:12px;font-weight:800}.post-create__field label em{color:#c53c32;font-style:normal}.post-create__field input,.post-create__field textarea,.post-create__field select{width:100%;padding:11px 12px;color:#253b31;background:#fff;border:1px solid #d1ddd5;border-radius:8px;font:500 13px/1.5 Inter,ui-sans-serif,system-ui,sans-serif;outline:0;transition:border .16s,box-shadow .16s}.post-create__field input:focus,.post-create__field textarea:focus,.post-create__field select:focus{border-color:#0b7f42;box-shadow:0 0 0 3px rgba(11,127,66,.13)}.post-create .is-error{border-color:#c53c32!important}.post-create__field-meta{display:flex;justify-content:space-between;gap:12px;color:#8a9c92;font-size:10px}.post-create__field-meta output{font-variant-numeric:tabular-nums}.post-create__hint{margin:0;color:#8a9c92;font-size:10px;line-height:1.5}.post-create__error{margin:0;color:#b42f27;font-size:11px;font-weight:700}.post-create__rich-text{overflow:hidden;border:1px solid #d1ddd5;border-radius:9px}.post-create__rich-text:focus-within{border-color:#0b7f42;box-shadow:0 0 0 3px rgba(11,127,66,.13)}.post-create__toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:3px;padding:7px 8px;background:#f8fdf9;border-bottom:1px solid #d1ddd5}.post-create__toolbar select{width:auto;min-width:112px;padding:5px 25px 5px 7px;border:0;background:transparent;font-size:11px;font-weight:700}.post-create__toolbar>span{width:1px;height:21px;margin:0 4px;background:#d1ddd5}.post-create__toolbar button{display:grid;width:29px;height:29px;place-items:center;color:#365145;background:transparent;border:0;border-radius:5px;cursor:pointer}.post-create__toolbar button:hover,.post-create__toolbar button:focus-visible{color:#0b7f42;background:#e8f8ef;outline:0}.post-create__toolbar svg{width:15px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:1.8}.post-create__editable{min-height:390px;padding:16px;color:#2c3e36;outline:0;font:500 14px/1.72 Inter,ui-sans-serif,system-ui,sans-serif}.post-create__editable:empty:before{color:#9aa9a0;content:'Bắt đầu viết nội dung bài viết...';pointer-events:none}.post-create__editable h2,.post-create__editable h3{margin:1.2em 0 .5em;color:#062d1c;line-height:1.25}.post-create__editable h2{font-size:23px}.post-create__editable h3{font-size:18px}.post-create__editable blockquote{padding:8px 14px;margin:1em 0;background:#f8fdf9;border-left:3px solid #fbb116}.post-create__editable ul,.post-create__editable ol{padding-left:24px}.post-create__seo{overflow:hidden}.post-create__seo summary{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:18px 22px;cursor:pointer;list-style:none}.post-create__seo summary::-webkit-details-marker{display:none}.post-create__seo summary span{display:flex;align-items:center;gap:9px;color:#062d1c;font-size:13px;font-weight:800}.post-create__seo summary svg{width:17px;fill:none;stroke:#0b7f42;stroke-width:2}.post-create__seo summary small{color:#8a9c92;font-size:10px}.post-create__seo-content{padding:22px;border-top:1px solid #e5ede7}.post-create__sidebar{position:sticky;top:104px;display:grid;gap:18px}.post-create__side-card{padding:22px}.post-create__side-card header{padding-bottom:17px;margin-bottom:18px;border-bottom:1px solid #e5ede7}.post-create__switch-row{position:relative;display:grid;grid-template-columns:1fr 38px;gap:13px;align-items:center;padding:12px;margin-bottom:19px;background:#f8fdf9;border-radius:10px;cursor:pointer}.post-create__switch-row span{display:grid;gap:3px}.post-create__switch-row b{color:#294437;font-size:11px}.post-create__switch-row small{color:#819188;font-size:9px;line-height:1.4}.post-create__switch-row input{position:absolute;opacity:0}.post-create__switch-row>i{position:relative;width:38px;height:22px;background:#cbd7cf;border-radius:999px;transition:.2s}.post-create__switch-row>i:after{position:absolute;top:3px;left:3px;width:16px;height:16px;background:#fff;border-radius:50%;box-shadow:0 1px 3px rgba(0,0,0,.2);content:'';transition:.2s}.post-create__switch-row input:checked+i{background:#0b7f42}.post-create__switch-row input:checked+i:after{transform:translateX(16px)}.post-create__save{display:flex;width:100%;min-height:45px;align-items:center;justify-content:center;gap:8px;color:#fff;background:#0b7f42;border:0;border-radius:9px;font-size:12px;font-weight:800;cursor:pointer}.post-create__save:hover{background:#096b39}.post-create__save svg{width:17px;fill:none;stroke:currentColor;stroke-width:2}.post-create__cancel{display:block;margin-top:12px;color:#718278;font-size:11px;font-weight:700;text-align:center;text-decoration:none}.post-create__image-picker{position:relative;display:grid;min-height:174px;overflow:hidden;place-items:center;background:#f8fdf9;border:1px dashed #a9c6b2;border-radius:11px;cursor:pointer}.post-create__image-picker>span:first-child{display:grid;justify-items:center;gap:7px;color:#0b7f42;text-align:center}.post-create__image-picker svg{width:30px;fill:none;stroke:currentColor;stroke-width:1.5}.post-create__image-picker b{font-size:11px}.post-create__image-picker small{color:#8a9c92;font-size:9px}.post-create__image-picker img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}.post-create__image-overlay{position:absolute;right:0;bottom:0;left:0;padding:8px;color:#fff;background:rgba(6,45,28,.78);font-size:10px;font-weight:800;text-align:center;opacity:0;transition:.18s}.post-create__image-picker:has(img):hover .post-create__image-overlay{opacity:1}.post-create__side-card>.post-create__hint{margin-top:10px}@media(max-width:1050px){.post-create__form{grid-template-columns:minmax(0,1fr) 285px}}@media(max-width:850px){.post-create__form{grid-template-columns:1fr}.post-create__sidebar{position:static;grid-template-columns:1fr 1fr}.post-create__publish{grid-column:1/-1;grid-row:3}.post-create__heading{align-items:flex-start}.post-create__card{padding:22px}}@media(max-width:620px){.post-create__heading{display:grid}.post-create__state{justify-self:start}.post-create__sidebar{grid-template-columns:1fr}.post-create__publish{grid-column:auto;grid-row:auto}.post-create__card{padding:17px}.post-create__toolbar>span{display:none}.post-create__editable{min-height:320px}.post-create__field-meta span{display:none}}
</style>
@endpush

@push('styles')
<style>
    .post-create__toolbar .post-create__list-icon{width:17px;height:17px}.post-create__toolbar .post-create__list-icon circle{fill:currentColor;stroke:none}.post-create__toolbar .post-create__list-icon text{fill:currentColor;stroke:none;font:700 7px Inter,Arial,sans-serif}.post-create__editable ul{list-style:disc outside}.post-create__editable ol{list-style:decimal outside}.post-create__editable li{display:list-item;margin:.25em 0}
    .post-create__toolbar #editor-font{min-width:105px}.post-create__toolbar #editor-font-size{min-width:76px}.post-create__toolbar #editor-image-layout{max-width:150px}.post-create__upload-status{margin-left:auto;padding:0 5px;color:#0b7f42;font-size:10px;font-weight:800}.post-create__upload-status.is-error{color:#b42318}
    .post-create__editable{font:500 14px/1.7 Inter,ui-sans-serif,system-ui,sans-serif}.post-create__editable img{display:block;max-width:100%;height:auto;margin:18px auto;border-radius:9px;cursor:pointer}.post-create__editable img.is-selected{outline:3px solid rgba(11,127,66,.3);outline-offset:3px}.post-create__editable font[face="Georgia"],.post-create__editable font[face="Times New Roman"]{line-height:1.75}
    .post-create__image-resizer{display:flex;align-items:center;flex-wrap:wrap;gap:8px;padding:9px 11px;background:#f1f8f3;border-top:1px solid #d1ddd5}.post-create__image-resizer[hidden]{display:none}.post-create__image-resizer strong{color:#294b39;font-size:10px}.post-create__image-resizer input{width:130px;accent-color:#0b7f42}.post-create__image-resizer output{min-width:35px;color:#0b7f42;font-size:10px;font-weight:900}.post-create__image-resizer>div{display:flex;gap:3px}.post-create__image-resizer button{min-height:26px;padding:0 7px;color:#365145;background:#fff;border:1px solid #cbdcd1;border-radius:5px;font-size:9px;font-weight:800;cursor:pointer}.post-create__image-resizer button:hover{color:#087841;border-color:#87b99b}.post-create__image-resizer .post-create__image-remove{margin-left:auto;color:#a12b23;border-color:#e5bbb7}
    .post-create__editable .article-gallery{display:grid!important;gap:8px;width:100%;margin:20px 0}.post-create__editable .article-gallery figure{min-width:0;overflow:hidden;margin:0;background:#e8efe9;border-radius:9px}.post-create__editable .article-gallery img{display:block;width:100%!important;height:100%;margin:0;object-fit:cover;border-radius:0;cursor:pointer}.post-create__editable .article-gallery--pair-portrait{grid-template-columns:minmax(0,1fr)!important}.post-create__editable .article-gallery--pair-portrait figure{aspect-ratio:2/1}.post-create__editable .article-gallery--pair-landscape{grid-template-columns:repeat(2,minmax(0,1fr))!important}.post-create__editable .article-gallery--pair-landscape figure{aspect-ratio:4/3}.post-create__editable .article-gallery--trio-left{grid-template-columns:1.05fr .95fr;grid-template-rows:repeat(2,155px)}.post-create__editable .article-gallery--trio-left figure:first-child{grid-row:1/3}.post-create__editable .article-gallery--trio-top{grid-template-columns:repeat(2,1fr)}.post-create__editable .article-gallery--trio-top figure:first-child{grid-column:1/3;aspect-ratio:2/1}.post-create__editable .article-gallery--trio-top figure:not(:first-child){aspect-ratio:1/1}.post-create__editable .article-gallery--quad-grid{grid-template-columns:repeat(2,1fr)}.post-create__editable .article-gallery--quad-grid figure{aspect-ratio:1/1}.post-create__editable .article-gallery--quad-feature{grid-template-columns:repeat(3,1fr)}.post-create__editable .article-gallery--quad-feature figure:first-child{grid-column:1/4;aspect-ratio:2/1}.post-create__editable .article-gallery--quad-feature figure:not(:first-child){aspect-ratio:1/1}.post-create__editable .article-gallery--five-grid{grid-template-columns:repeat(6,1fr)}.post-create__editable .article-gallery--five-grid figure:nth-child(-n+2){grid-column:span 3;aspect-ratio:4/3}.post-create__editable .article-gallery--five-grid figure:nth-child(n+3){grid-column:span 2;aspect-ratio:1/1}
    @media(max-width:640px){.post-create__toolbar #editor-font{min-width:88px}.post-create__toolbar #editor-image-layout{max-width:120px}.post-create__editable .article-gallery--trio-left{grid-template-rows:repeat(2,100px)}}
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const form = document.querySelector('.post-create__form');
        const editor = document.getElementById('content-editor');
        const source = document.getElementById('content');
        const block = document.getElementById('editor-block');
        const font = document.getElementById('editor-font');
        const fontSize = document.getElementById('editor-font-size');
        const imageLayout = document.getElementById('editor-image-layout');
        const imageButton = document.getElementById('editor-image-button');
        const editorImageInput = document.getElementById('editor-image-input');
        const uploadStatus = document.getElementById('editor-upload-status');
        const imageResizer = document.getElementById('editor-image-resizer');
        const imageWidth = document.getElementById('editor-image-width');
        const imageWidthOutput = document.getElementById('editor-image-width-output');
        const imageRemove = document.getElementById('editor-image-remove');
        if (!form || !editor || !source || !block || !font || !fontSize || !imageLayout || !imageButton || !editorImageInput || !uploadStatus || !imageResizer || !imageWidth || !imageWidthOutput || !imageRemove) return;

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
        editor.closest('.post-create__rich-text').querySelector('.post-create__toolbar')
            .addEventListener('pointerdown', saveSelection, true);

        let selectedImage = null;
        const closeImageResizer = () => {
            selectedImage?.classList.remove('is-selected');
            selectedImage = null;
            imageResizer.hidden = true;
        };
        const selectImage = (image) => {
            selectedImage?.classList.remove('is-selected');
            selectedImage = image;
            selectedImage.classList.add('is-selected');
            const width = Math.min(100, Math.max(20, parseInt(selectedImage.style.width, 10) || 100));
            imageWidth.value = width;
            imageWidthOutput.value = `${width}%`;
            imageResizer.hidden = false;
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
        imageButton.addEventListener('click', () => editorImageInput.click());
        editorImageInput.addEventListener('change', async () => {
            const files = Array.from(editorImageInput.files);
            if (!files.length) return;

            const layout = imageLayout.value;
            const expectedCounts = {single: 1, 'pair-portrait': 2, 'pair-landscape': 2, 'trio-left': 3, 'trio-top': 3, 'quad-grid': 4, 'quad-feature': 4, 'five-grid': 5};
            const expectedCount = expectedCounts[layout];
            if (files.length !== expectedCount) {
                uploadStatus.classList.add('is-error');
                uploadStatus.textContent = `Bố cục này cần đúng ${expectedCount} ảnh.`;
                editorImageInput.value = '';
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
                editorImageInput.value = '';
            }
        });

        ['title', 'summary'].forEach((id) => {
            const input = document.getElementById(id);
            const output = document.querySelector(`[data-count-for="${id}"]`);
            const update = () => { output.textContent = `${input.value.length}/${input.maxLength}`; };
            input.addEventListener('input', update);
            update();
        });

        const imageInput = document.getElementById('thumbnail');
        const picker = document.querySelector('.post-create__image-picker');
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) return;
            const image = document.createElement('img');
            image.alt = 'Ảnh đại diện xem trước';
            image.src = URL.createObjectURL(file);
            picker.querySelector('img, #thumbnail-placeholder')?.remove();
            picker.prepend(image);
        });

        form.addEventListener('submit', (event) => {
            sync();
            if (!editor.textContent.trim()) {
                event.preventDefault();
                editor.focus();
                editor.closest('.post-create__rich-text').classList.add('is-error');
            }
        });
    })();
</script>
@endpush

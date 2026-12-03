<x-layouts.admin title="Pengaturan Situs" subtitle="Identitas instansi dan informasi kontak yang tampil pada portal."
                  :breadcrumbs="[['label' => 'Pengaturan Situs']]">
    <div class="panel">
        <div class="panel-body p-4">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <x-admin.errors />

                <div class="row g-3">
                    <div class="col-lg-7">
                        <label class="form-label" for="site_name">Nama portal <span class="text-danger">*</span></label>
                        <input type="text" id="site_name" name="site_name"
                               class="form-control @error('site_name') is-invalid @enderror"
                               value="{{ old('site_name', $settings['site_name'] ?? '') }}" maxlength="120" required>
                        @error('site_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-lg-5">
                        <label class="form-label" for="copyright">Baris hak cipta</label>
                        <input type="text" id="copyright" name="copyright"
                               class="form-control @error('copyright') is-invalid @enderror"
                               value="{{ old('copyright', $settings['copyright'] ?? '') }}" maxlength="255">
                        @error('copyright')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="site_tagline">Tagline</label>
                        <input type="text" id="site_tagline" name="site_tagline"
                               class="form-control @error('site_tagline') is-invalid @enderror"
                               value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" maxlength="255">
                        @error('site_tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="office_name">Nama instansi</label>
                        <input type="text" id="office_name" name="office_name"
                               class="form-control @error('office_name') is-invalid @enderror"
                               value="{{ old('office_name', $settings['office_name'] ?? '') }}" maxlength="160">
                        @error('office_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea id="address" name="address" rows="2"
                                  class="form-control @error('address') is-invalid @enderror"
                                  maxlength="500">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-lg-4">
                        <label class="form-label" for="phone">Telepon</label>
                        <input type="text" id="phone" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $settings['phone'] ?? '') }}" maxlength="40">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-lg-4">
                        <label class="form-label" for="fax">Faks</label>
                        <input type="text" id="fax" name="fax"
                               class="form-control @error('fax') is-invalid @enderror"
                               value="{{ old('fax', $settings['fax'] ?? '') }}" maxlength="40">
                        @error('fax')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-lg-4">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $settings['email'] ?? '') }}" maxlength="255">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="vision">Visi</label>
                        <textarea id="vision" name="vision" rows="3"
                                  class="form-control @error('vision') is-invalid @enderror"
                                  maxlength="1000">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
                        @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="missions">Misi</label>
                        <textarea id="missions" name="missions" rows="6"
                                  class="form-control @error('missions') is-invalid @enderror"
                                  maxlength="6000"
                                  placeholder="Satu butir misi per baris">{{ old('missions', $missionsText) }}</textarea>
                        @error('missions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Tulis satu butir per baris. Baris kosong diabaikan.</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        <x-icon name="save" :size="16" /> Simpan pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>

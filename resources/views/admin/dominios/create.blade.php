<x-admin-layout>
<div class="col-lg-12">
    <div class="card card-default card-md mb-4">
        <div class="card-body pb-md-50">
            <form action="{{ route('dominios.store') }}" method="POST">
                @csrf
                <div class="form-row mx-n15">
                    <div class="col-md-6 mb-3 px-15">
                        <label for="validationServer03" class="il-gray fs-14 fw-500 align-center">Nombre</label>
                        <input type="text"
                               name="id"
                               class="form-control ih-medium ip-light radius-xs b-light @error('id') is-invalid @enderror"
                               id="validationServer03"
                               aria-describedby="validationServer03Feedback"
                               placeholder="Nombre"
                               value="{{ old('id') }}"
                               >
                        @error('id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <button class="btn btn-primary px-30" type="submit">Enviar</button>
            </form>
        </div>
    </div>
</div>
</x-admin-layout>

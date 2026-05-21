@extends('layouts.app')
@section('titulo', 'Nueva venta')

@section('contenido')
@if(!$cajaAbierta)
<div class="alert alert-warning d-flex align-items-center">
    <i class="bi bi-exclamation-triangle me-2 fs-4"></i>
    <div>
        Debe <strong>abrir caja</strong> antes de registrar ventas.
        <a href="{{ route('caja.index') }}" class="alert-link">Ir a caja &raquo;</a>
    </div>
</div>
@endif

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-search me-1"></i> Productos</span>
                <input type="text" id="bProducto" class="form-control form-control-sm w-auto" placeholder="Buscar...">
            </div>
            <div class="card-body" style="max-height:580px; overflow-y:auto;">
                <ul class="nav nav-pills mb-3" id="tabCat">
                    <li class="nav-item"><a class="nav-link active" data-cat="all" href="#">Todos</a></li>
                    @foreach($categorias as $c)
                    <li class="nav-item"><a class="nav-link" data-cat="{{ $c->id }}" href="#">{{ $c->nombre }}</a></li>
                    @endforeach
                </ul>
                <div class="row g-2" id="gridProd">
                    @foreach($productos as $p)
                    <div class="col-6 col-md-4 col-xl-3 prod-item" data-cat="{{ $p->categoria_id }}" data-nombre="{{ Str::lower($p->nombre) }}">
                        <div class="pos-producto h-100" data-id="{{ $p->id }}" data-nombre="{{ $p->nombre }}" data-precio="{{ $p->precio_venta }}" data-stock="{{ $p->stock_diario }}">
                            <i class="bi bi-bag-fill fs-3 text-secondary"></i>
                            <div class="small mt-1">{{ $p->nombre }}</div>
                            <div class="precio">Bs {{ number_format($p->precio_venta, 2) }}</div>
                            <small class="text-muted">Stock: {{ $p->stock_diario }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-receipt me-1"></i> Carrito</div>
            <div class="card-body">
                <div class="row g-2 mb-2">
                    <div class="col-7"><label class="form-label small">Cliente</label>
                        <div class="autocomplete" id="acCliente">
                            <input type="hidden" id="cliente_id" value="">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" id="cliente_buscar" class="form-control"
                                       placeholder="Buscar por nombre, NIT o celular…" autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary d-none" id="btnLimpiarCliente" title="Limpiar selección">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <ul class="ac-dropdown" id="acDropdown"></ul>
                            <small class="ac-hint" id="acHint">Sin seleccionar → será «Cliente general»</small>
                        </div>
                    </div>
                    <div class="col-5"><label class="form-label small">Tipo</label>
                        <select id="tipo_venta" class="form-select">
                            <option value="local">Local</option>
                            <option value="para_llevar">Para llevar</option>
                            <option value="delivery">Delivery</option>
                        </select>
                    </div>
                </div>

                <div id="zonaDelivery" class="border rounded p-2 mb-2 d-none bg-light">
                    <div class="row g-2">
                        <div class="col-12"><label class="form-label small mb-0">Dirección entrega *</label>
                            <input type="text" id="d_direccion" class="form-control form-control-sm"
                                   placeholder="Ej: Av. Heroínas 1234" maxlength="255"></div>
                        <div class="col-6"><label class="form-label small mb-0">Referencia</label>
                            <input type="text" id="d_referencia" class="form-control form-control-sm"
                                   placeholder="Junto a la farmacia" maxlength="255"></div>
                        <div class="col-6"><label class="form-label small mb-0">Costo envío (Bs)</label>
                            <input type="text" id="d_costo" class="form-control form-control-sm"
                                   data-tipo="decimal" placeholder="Ej: 10.00" inputmode="decimal" value="0"></div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height:240px; overflow-y:auto;">
                    <table class="table table-sm">
                        <thead><tr><th>Producto</th><th class="text-end">Precio</th><th class="text-center">Cant.</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                        <tbody id="tblCarrito"><tr><td colspan="5" class="text-center text-muted py-3">Sin productos</td></tr></tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-2"><span>Subtotal:</span><strong id="sSubtotal">Bs 0.00</strong></div>
                <div class="d-flex align-items-center mt-1">
                    <span class="me-2">Descuento:</span>
                    <input type="text" id="descuento" class="form-control form-control-sm w-50"
                           data-tipo="decimal" inputmode="decimal" placeholder="0.00" value="0">
                </div>
                <hr>
                <div class="d-flex justify-content-between fs-4"><span>Total:</span><strong class="text-orange" id="sTotal">Bs 0.00</strong></div>

                <hr>
                <h6 class="text-muted">Pagos</h6>
                <div id="zonaPagos">
                    <div class="row g-2 pago-row mb-2">
                        <div class="col-5"><select class="form-select form-select-sm metodo">@foreach($metodos as $m)<option value="{{ $m->id }}">{{ $m->nombre }}</option>@endforeach</select></div>
                        <div class="col-4"><input type="text" class="form-control form-control-sm monto" data-tipo="decimal" inputmode="decimal" placeholder="0.00"></div>
                        <div class="col-3"><input type="text" class="form-control form-control-sm referencia" placeholder="Ref."></div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnPago"><i class="bi bi-plus"></i> Agregar pago</button>

                <div class="mt-3"><textarea id="observacion" class="form-control form-control-sm" rows="2" placeholder="Observación..."></textarea></div>
                <button type="button" id="btnRegistrar" class="btn btn-primario w-100 mt-3" {{ $cajaAbierta ? '' : 'disabled' }}>
                    <i class="bi bi-check2-circle me-1"></i> Registrar venta
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    let carrito = []; // {id, nombre, precio, cantidad, stock}

    // ====== AUTOCOMPLETE DE CLIENTES ======
    const URL_BUSCAR_CLIENTES = "{{ route('clientes.buscar') }}";
    const $acInput    = $('#cliente_buscar');
    const $acHidden   = $('#cliente_id');
    const $acDropdown = $('#acDropdown');
    const $acHint     = $('#acHint');
    const $btnLimpiar = $('#btnLimpiarCliente');
    let acTimer;
    let acResultados = [];
    let acIndice = -1;

    function acRender(items){
        acResultados = items;
        acIndice = -1;
        if (!items.length){
            $acDropdown.html('<li class="vacio">Sin coincidencias</li>').addClass('mostrar');
            return;
        }
        const html = items.map((c, i) => {
            const nombre = `${c.nombres} ${c.apellidos ?? ''}`.trim();
            const meta = [
                c.celular ? '<i class="bi bi-telephone"></i> ' + c.celular : '',
                c.nit     ? 'NIT: ' + c.nit                                 : ''
            ].filter(Boolean).join(' · ');
            return `
                <li data-i="${i}">
                    <div class="ac-nombre">${nombre}</div>
                    ${meta ? '<div class="ac-meta">' + meta + '</div>' : ''}
                </li>`;
        }).join('');
        $acDropdown.html(html).addClass('mostrar');
    }

    function acCerrar(){ $acDropdown.removeClass('mostrar'); acIndice = -1; }

    function acSeleccionar(item){
        const nombre = `${item.nombres} ${item.apellidos ?? ''}`.trim();
        $acInput.val(nombre);
        $acHidden.val(item.id);
        $acHint.html('<i class="bi bi-check-circle-fill"></i> Cliente: <strong>' + nombre + '</strong>').addClass('sel');
        $btnLimpiar.removeClass('d-none');
        acCerrar();
    }

    function acLimpiar(){
        $acInput.val('');
        $acHidden.val('');
        $acHint.text('Sin seleccionar → será «Cliente general»').removeClass('sel');
        $btnLimpiar.addClass('d-none');
        acCerrar();
        $acInput.focus();
    }

    function acBuscar(q){
        $acHint.text('Buscando…').removeClass('sel');
        $.get(URL_BUSCAR_CLIENTES, { q })
            .done(list => {
                acRender(list);
                $acHint.text(list.length ? list.length + ' resultado(s)' : 'Sin coincidencias');
            })
            .fail(() => { $acHint.text('Error al buscar clientes'); acCerrar(); });
    }

    $acInput.on('input', function(){
        clearTimeout(acTimer);
        const q = this.value.trim();
        // Al editar, deselecciona cualquier cliente previo
        if ($acHidden.val()){
            $acHidden.val('');
            $btnLimpiar.addClass('d-none');
            $acHint.removeClass('sel');
        }
        if (!q){
            acCerrar();
            $acHint.text('Sin seleccionar → será «Cliente general»');
            return;
        }
        acTimer = setTimeout(() => acBuscar(q), 200);
    });

    $acInput.on('focus', function(){
        // Al hacer focus sin texto: mostrar los más recientes
        if (!this.value.trim() && !$acHidden.val()){
            acBuscar('');
        } else if (acResultados.length){
            $acDropdown.addClass('mostrar');
        }
    });

    // Navegación con teclado
    $acInput.on('keydown', function(e){
        const items = $acDropdown.find('li[data-i]');
        if (!items.length) return;
        if (e.key === 'ArrowDown'){
            e.preventDefault();
            acIndice = Math.min(acIndice + 1, items.length - 1);
        } else if (e.key === 'ArrowUp'){
            e.preventDefault();
            acIndice = Math.max(acIndice - 1, 0);
        } else if (e.key === 'Enter'){
            if (acIndice >= 0){
                e.preventDefault();
                acSeleccionar(acResultados[acIndice]);
            }
            return;
        } else if (e.key === 'Escape'){
            acCerrar();
            return;
        } else { return; }
        items.removeClass('activo');
        items.eq(acIndice).addClass('activo')[0]?.scrollIntoView({ block:'nearest' });
    });

    // Click en una opción
    $(document).on('mousedown', '#acDropdown li[data-i]', function(e){
        e.preventDefault(); // evita perder el focus antes del click
        const i = +$(this).data('i');
        if (acResultados[i]) acSeleccionar(acResultados[i]);
    });

    $btnLimpiar.on('click', acLimpiar);

    // Click afuera: cierra dropdown
    $(document).on('click', function(e){
        if (!$(e.target).closest('#acCliente').length) acCerrar();
    });

    // Filtros
    $('#tabCat a').on('click', function(e){
        e.preventDefault(); $('#tabCat a').removeClass('active'); $(this).addClass('active');
        const cat = $(this).data('cat');
        $('.prod-item').show();
        if (cat !== 'all') $('.prod-item').not(`[data-cat="${cat}"]`).hide();
    });
    $('#bProducto').on('input', function(){
        const q = this.value.toLowerCase().trim();
        $('.prod-item').each(function(){
            $(this).toggle($(this).data('nombre').includes(q));
        });
    });

    // Agregar producto
    $(document).on('click', '.pos-producto', function(){
        const id = $(this).data('id');
        const item = carrito.find(c => c.id === id);
        const stock = +$(this).data('stock');
        if (item) {
            if (item.cantidad + 1 > stock) return notify.warn('Stock insuficiente.');
            item.cantidad += 1;
        } else {
            carrito.push({
                id, nombre: $(this).data('nombre'),
                precio: +$(this).data('precio'),
                cantidad: 1, stock
            });
        }
        render();
    });

    function render(){
        if (!carrito.length) {
            $('#tblCarrito').html('<tr><td colspan="5" class="text-center text-muted py-3">Sin productos</td></tr>');
        } else {
            $('#tblCarrito').html(carrito.map((c, i) => `
                <tr>
                    <td>${c.nombre}</td>
                    <td class="text-end">Bs ${c.precio.toFixed(2)}</td>
                    <td class="text-center"><input type="number" min="1" max="${c.stock}" value="${c.cantidad}" class="form-control form-control-sm cnt" data-i="${i}" style="width:70px;"></td>
                    <td class="text-end">Bs ${(c.precio*c.cantidad).toFixed(2)}</td>
                    <td><button class="btn btn-sm btn-outline-danger del" data-i="${i}"><i class="bi bi-x"></i></button></td>
                </tr>`).join(''));
        }
        const subtotal = carrito.reduce((s,c) => s + c.precio*c.cantidad, 0);
        const desc = parseFloat($('#descuento').val() || 0);
        const total = Math.max(0, subtotal - desc);
        $('#sSubtotal').text('Bs ' + subtotal.toFixed(2));
        $('#sTotal').text('Bs ' + total.toFixed(2));
    }

    $(document).on('input', '.cnt', function(){
        const i = +$(this).data('i'); let v = +this.value;
        if (v < 1) v = 1; if (v > carrito[i].stock) { v = carrito[i].stock; notify.warn('Stock máximo.'); }
        carrito[i].cantidad = v; render();
    });
    $(document).on('click', '.del', function(){ carrito.splice($(this).data('i'),1); render(); });
    $('#descuento').on('input', render);

    $('#tipo_venta').on('change', function(){
        $('#zonaDelivery').toggleClass('d-none', this.value !== 'delivery');
    });

    $('#btnPago').on('click', function(){
        $('#zonaPagos').append(`
            <div class="row g-2 pago-row mb-2">
                <div class="col-5"><select class="form-select form-select-sm metodo">@foreach($metodos as $m)<option value="{{ $m->id }}">{{ $m->nombre }}</option>@endforeach</select></div>
                <div class="col-3"><input type="text" class="form-control form-control-sm monto" data-tipo="decimal" inputmode="decimal" placeholder="0.00"></div>
                <div class="col-3"><input type="text" class="form-control form-control-sm referencia" placeholder="Ref."></div>
                <div class="col-1"><button type="button" class="btn btn-sm btn-outline-danger del-pago"><i class="bi bi-x"></i></button></div>
            </div>`);
    });
    $(document).on('click','.del-pago', function(){ $(this).closest('.pago-row').remove(); });

    // Buscar clientes con teclado (manual)
    $('#cliente_id').on('focus', function(){ if (this.options.length <= 1) refrescarClientes(); });

    $('#btnRegistrar').on('click', function(){
        if (!carrito.length) return notify.warn('Agregue al menos un producto.');

        const pagos = [];
        $('.pago-row').each(function(){
            const m = parseFloat($(this).find('.monto').val() || 0);
            if (m > 0) pagos.push({
                metodo_pago_id: $(this).find('.metodo').val(),
                monto: m,
                referencia: $(this).find('.referencia').val()
            });
        });
        if (!pagos.length) return notify.warn('Registre al menos un pago.');

        const payload = {
            _token: '{{ csrf_token() }}',
            cliente_id: $('#cliente_id').val() || null,
            tipo_venta: $('#tipo_venta').val(),
            descuento: parseFloat($('#descuento').val() || 0),
            observacion: $('#observacion').val(),
            detalle: carrito.map(c => ({ producto_id: c.id, cantidad: c.cantidad })),
            pagos
        };

        if (payload.tipo_venta === 'delivery') {
            payload.delivery = {
                direccion_entrega: $('#d_direccion').val(),
                referencia: $('#d_referencia').val(),
                costo_envio: parseFloat($('#d_costo').val() || 0),
            };
        }

        $.ajax({
            url: "{{ route('ventas.guardar') }}",
            method: 'POST', data: payload
        })
        .done(r => {
            Swal.fire({
                icon:'success', title:'Venta registrada',
                text: r.mensaje + ' (ID: ' + r.venta_id + ')',
                showCancelButton:true,
                confirmButtonText: 'Imprimir ticket',
                cancelButtonText: 'Nueva venta',
                confirmButtonColor: '#ea580c'
            }).then(res => {
                if (res.isConfirmed) {
                    window.open("{{ url('ventas/ticket') }}/" + r.venta_id, '_blank');
                }
                location.reload();
            });
        })
        .fail(xhr => notify.err(xhr.responseJSON?.mensaje || 'Error al registrar la venta.'));
    });
});
</script>
@endpush

<!-- ===== VARIANT SELECTOR MODAL ===== -->
<!-- Include once in layout. Trigger: openVariantModal(productData) -->
<div id="variantModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.55);backdrop-filter:blur(5px);align-items:flex-end;justify-content:center;" onclick="if(event.target===this)closeVariantModal()">
    <div id="variantModalPanel" style="background:#fff;border-radius:24px 24px 0 0;width:100%;max-width:480px;transform:translateY(100%);transition:transform 0.35s cubic-bezier(0.32,0.72,0,1);overflow:hidden;">

        <!-- Handle bar -->
        <div style="padding:12px;text-align:center;">
            <div style="width:36px;height:4px;background:#E2E8F0;border-radius:4px;margin:0 auto;"></div>
        </div>

        <!-- Header -->
        <div style="padding:0 24px 16px;border-bottom:1px solid #F1F5F9;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                <div>
                    <h5 id="vmProductName" style="font-weight:800;font-size:1.05rem;color:#0F172A;margin:0 0 2px;"></h5>
                    <p id="vmProductUnit" style="font-size:0.78rem;color:#94A3B8;margin:0;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;"></p>
                </div>
                <button onclick="closeVariantModal()" style="background:#F1F5F9;border:none;border-radius:10px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;font-size:0.9rem;color:#64748B;">✕</button>
            </div>
        </div>

        <!-- Variant Groups (injected by JS) -->
        <div id="vmGroups" style="padding:20px 24px;max-height:55vh;overflow-y:auto;display:flex;flex-direction:column;gap:20px;"></div>

        <!-- Quantity row -->
        <div style="padding:0 24px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <span style="font-size:0.82rem;font-weight:700;color:#64748B;">JUMLAH</span>
            <div style="display:flex;align-items:center;gap:10px;">
                <button onclick="vmChangeQty(-1)" style="width:34px;height:34px;border:1.5px solid #E2E8F0;border-radius:8px;background:#fff;font-size:1.1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;font-weight:700;color:#0F172A;">−</button>
                <input type="number" id="vmQty" value="1" min="1"
                       style="width:50px;text-align:center;font-size:1rem;font-weight:800;color:#0F172A;border:1.5px solid #E2E8F0;border-radius:8px;padding:4px 6px;outline:none;"
                       oninput="vmValidateQty(this)">
                <button onclick="vmChangeQty(1)"  style="width:34px;height:34px;border:1.5px solid #E2E8F0;border-radius:8px;background:#fff;font-size:1.1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;font-weight:700;color:#0F172A;">+</button>
            </div>
        </div>

        <!-- Footer button -->
        <div style="padding:0 24px 28px;">
            <form id="vmForm" action="/cart/add" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" id="vmProductId">
                <input type="hidden" name="quantity"   id="vmQuantity" value="1">
                <input type="hidden" name="variant"    id="vmVariantJson" value="">
                <button type="button" id="vmAddBtn" onclick="vmSubmit()"
                    style="width:100%;padding:15px;background:#1C1C1E;color:#fff;border:none;border-radius:14px;font-size:0.95rem;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;opacity:0.5;transition:opacity 0.2s,background 0.2s;" disabled>
                    <i class="fa-solid fa-bag-shopping"></i> Tambah Keranjang
                </button>
            </form>
        </div>

    </div>
</div>

<script>
// ── State ────────────────────────────────────────────
let vmState = { productId: null, stock: 1, qty: 1, groups: [], selections: {} };

// ── Open Modal ───────────────────────────────────────
function openVariantModal(data) {
    if (typeof isLoggedIn !== 'undefined' && !isLoggedIn) {
        Swal.fire({
            icon: 'warning',
            title: 'Belum Login',
            html: 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.',
            confirmButtonText: '<i class="fa-solid fa-right-to-bracket"></i> Login Sekarang',
            confirmButtonColor: '#2563EB',
            showCancelButton: true,
            cancelButtonText: 'Nanti Saja',
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = '/auth/login';
            }
        });
        return;
    }

    // data = { id, name, unit, stock, variants: [{name, options:[]}] }
    vmState = { productId: data.id, stock: data.stock, qty: 1, groups: data.variants || [], selections: {} };

    document.getElementById('vmProductName').textContent = data.name;
    document.getElementById('vmProductUnit').textContent = data.unit || '';
    document.getElementById('vmProductId').value = data.id;
    document.getElementById('vmQty').value = 1;
    document.getElementById('vmQty').max = data.stock;
    document.getElementById('vmQuantity').value = 1;
    document.getElementById('vmVariantJson').value = '';

    const groupsEl = document.getElementById('vmGroups');
    groupsEl.innerHTML = '';

    if (!data.variants || data.variants.length === 0) {
        // No variants → direct add
        document.getElementById('vmVariantJson').value = '{}';
        vmUpdateBtn();
    } else {
        data.variants.forEach((group, gi) => {
            const section = document.createElement('div');
            section.innerHTML = `
                <p style="font-size:0.72rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:1px;margin:0 0 10px;">
                    ${group.name}: <span id="vmLabel_${gi}" style="color:#EF4444;font-weight:700;">BELUM DIPILIH</span>
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:8px;" id="vmOptions_${gi}">
                    ${group.options.map((opt, oi) => `
                        <button type="button" onclick="vmSelect(${gi},'${opt}')"
                            id="vmOpt_${gi}_${oi}"
                            style="padding:8px 18px;border:1.5px solid #E2E8F0;border-radius:10px;background:#fff;font-size:0.85rem;font-weight:700;color:#334155;cursor:pointer;transition:all 0.15s;">
                            ${opt}
                        </button>
                    `).join('')}
                </div>`;
            groupsEl.appendChild(section);
        });
    }

    vmUpdateBtn();
    const modal = document.getElementById('variantModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        document.getElementById('variantModalPanel').style.transform = 'translateY(0)';
    }, 10);
}

function closeVariantModal() {
    document.getElementById('variantModalPanel').style.transform = 'translateY(100%)';
    setTimeout(() => {
        document.getElementById('variantModal').style.display = 'none';
        document.body.style.overflow = '';
    }, 350);
}

// ── Select Variant ───────────────────────────────────
function vmSelect(groupIdx, value) {
    vmState.selections[groupIdx] = value;
    const group = vmState.groups[groupIdx];

    // Update label
    const labelEl = document.getElementById('vmLabel_' + groupIdx);
    if (labelEl) {
        labelEl.textContent = value;
        labelEl.style.color = '#0F172A';
    }

    // Update button styles
    const opts = document.querySelectorAll('#vmOptions_' + groupIdx + ' button');
    opts.forEach(btn => {
        const isSelected = btn.textContent.trim() === value;
        btn.style.background    = isSelected ? '#0F172A' : '#fff';
        btn.style.color         = isSelected ? '#fff'    : '#334155';
        btn.style.borderColor   = isSelected ? '#0F172A' : '#E2E8F0';
    });

    vmUpdateBtn();
}

// ── Qty ──────────────────────────────────────────────
function vmChangeQty(delta) {
    vmState.qty = Math.max(1, Math.min(vmState.stock, vmState.qty + delta));
    document.getElementById('vmQty').value    = vmState.qty;
    document.getElementById('vmQuantity').value = vmState.qty;
}

// Validate manual qty input in variant modal
function vmValidateQty(input) {
    let val = parseInt(input.value);
    if (isNaN(val) || val < 1) {
        // Allow typing but don't force yet
        return;
    }
    if (val > vmState.stock) {
        val = vmState.stock;
        input.value = val;
    }
    vmState.qty = val;
    document.getElementById('vmQuantity').value = val;
}

// ── Update Button State ──────────────────────────────
function vmUpdateBtn() {
    const allSelected = vmState.groups.every((_, i) => vmState.selections[i] !== undefined);
    const btn = document.getElementById('vmAddBtn');
    btn.disabled = !allSelected;
    btn.style.opacity  = allSelected ? '1' : '0.45';
    btn.style.background = allSelected ? '#0F172A' : '#1C1C1E';

    if (allSelected) {
        // Build variant JSON
        const variantObj = {};
        vmState.groups.forEach((g, i) => {
            variantObj[g.name] = vmState.selections[i];
        });
        document.getElementById('vmVariantJson').value = JSON.stringify(variantObj);
    }
}

// ── Submit ───────────────────────────────────────────
function vmSubmit() {
    // Validate qty before submit
    const qtyInput = document.getElementById('vmQty');
    let val = parseInt(qtyInput.value);
    if (isNaN(val) || val < 1) {
        val = 1;
    }
    if (val > vmState.stock) {
        val = vmState.stock;
    }
    qtyInput.value = val;
    document.getElementById('vmQuantity').value = val;
    document.getElementById('vmForm').submit();
}
</script>

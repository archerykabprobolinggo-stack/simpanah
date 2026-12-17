const categoriesData = {
    AG: {
        BSR: { name: 'Busur & Komponen Utama', subs: ['Riser', 'Limbs', 'Busur Set (Complete Bow)'] },
        ACC: { name: 'Aksesoris Busur', subs: ['Sight / Visir', 'Stabilizer Set', 'Rest & Plunger', 'Clicker', 'String / Tali Busur'] },
        ARW: { name: 'Anak Panah & Komponen', subs: ['Anak Panah Set', 'Shaft (Batang Panah)', 'Point / Nock / Vanes'] },
        PRT: { name: 'Pelindung & Aksesoris', subs: ['Finger Tab / Release', 'Arm & Chest Guard', 'Quiver', 'Bow Stand', 'Tas Busur'] },
        TGT: { name: 'Lapangan & Target', subs: ['Bantalan Target', 'Target Face', 'Stand Bantalan', 'Paku Target', 'Net Penyenyerang'] }
    },
    GEN: {
        FAS: { name: 'Fasilitas & Lapangan', subs: ['Terpal Lapangan / Penutup Equipment', 'Karpet Alas Area Latihan', 'Tenda / Gazebo', 'Meja & Kursi', 'Papan Skor / Whiteboard'] },
        ELK: { name: 'Elektronik & Media', subs: ['Sound System / Speaker', 'Stopwatch / Timer', 'Laptop / Printer', 'Kamera / Tripod'] },
        TLK: { name: 'Perbaikan & Perawatan', subs: ['Bow Press & T-Gauge', 'Fletching Jig', 'Grain Scale', 'Set Kunci L & Toolkit'] },
        LOG: { name: 'Logistik & Medis', subs: ['Kotak P3K', 'APAR', 'Kabel Roll', 'Banner / Spanduk Klub'] }
    }
};

function updateCategories() {
    const groupEl = document.getElementById('group_type');
    const catSelect = document.getElementById('category_code');
    if (!groupEl || !catSelect) return;

    const group = groupEl.value;
    catSelect.innerHTML = '';

    if (categoriesData[group]) {
        for (const [code, data] of Object.entries(categoriesData[group])) {
            const opt = document.createElement('option');
            opt.value = code;
            opt.textContent = `${data.name} (${code})`;
            catSelect.appendChild(opt);
        }
    }

    updateSubCategories();
}

function updateSubCategories() {
    const groupEl = document.getElementById('group_type');
    const catSelect = document.getElementById('category_code');
    const subSelect = document.getElementById('sub_category');
    if (!groupEl || !catSelect || !subSelect) return;

    const group = groupEl.value;
    const catCode = catSelect.value;
    subSelect.innerHTML = '';

    if (categoriesData[group] && categoriesData[group][catCode]) {
        categoriesData[group][catCode].subs.forEach(sub => {
            const opt = document.createElement('option');
            opt.value = sub;
            opt.textContent = sub;
            subSelect.appendChild(opt);
        });
    }

    fetchAutoCode();
}

function fetchAutoCode() {
    const groupEl = document.getElementById('group_type');
    const catSelect = document.getElementById('category_code');
    const autoCodeEl = document.getElementById('auto_code');
    if (!groupEl || !catSelect || !autoCodeEl) return;

    const group = groupEl.value;
    const catCode = catSelect.value;

    fetch(`/admin/peralatan/generate-code?group_type=${group}&category_code=${catCode}`)
        .then(res => res.json())
        .then(data => {
            autoCodeEl.value = data.code;
        })
        .catch(err => console.error("Error generating code:", err));
}

function switchTab(type) {
    const contentAG = document.getElementById('content-AG');
    const contentGEN = document.getElementById('content-GEN');
    const tabAG = document.getElementById('tab-AG');
    const tabGEN = document.getElementById('tab-GEN');

    if (type === 'AG') {
        contentAG.classList.remove('hidden');
        contentGEN.classList.add('hidden');
        tabAG.className = 'px-4 py-2 text-xs font-bold rounded-xl transition bg-arkab-purple text-white';
        tabGEN.className = 'px-4 py-2 text-xs font-bold rounded-xl transition bg-slate-100 text-slate-600 hover:bg-slate-200';
    } else {
        contentGEN.classList.remove('hidden');
        contentAG.classList.add('hidden');
        tabGEN.className = 'px-4 py-2 text-xs font-bold rounded-xl transition bg-arkab-purple text-white';
        tabAG.className = 'px-4 py-2 text-xs font-bold rounded-xl transition bg-slate-100 text-slate-600 hover:bg-slate-200';
    }
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateCategories();

    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-edit')) {
            const btn = e.target;
            document.getElementById('editForm').action = '/admin/peralatan/' + btn.dataset.id;
            document.getElementById('edit_code').value = btn.dataset.code || '';
            document.getElementById('edit_name').value = btn.dataset.name || '';
            document.getElementById('edit_quantity').value = btn.dataset.quantity || 1;
            document.getElementById('edit_brand').value = btn.dataset.brand || '';
            document.getElementById('edit_condition').value = btn.dataset.condition || 'baik';
            document.getElementById('edit_specification').value = btn.dataset.specification || '';

            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    });
});
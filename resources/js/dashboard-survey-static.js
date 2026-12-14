import { setUpFormGeolocation } from './form-geolocation.js';

async function enhanceTable(section) {
    const { default: DataTable } = await import('datatables.net');
    const search = section.querySelector('[data-survey-search]');
    const pageLength = section.querySelector('[data-survey-page-length]');

    const table = new DataTable(section.querySelector('table'), {
        autoWidth: false,
        order: [],
        pageLength: Number(pageLength.value),
        search: { search: search.value },
        layout: {
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: { paging: { type: 'simple_numbers' } },
        },
        columnDefs: [
            { targets: 0, orderable: false, searchable: false },
        ],
        language: {
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ entri',
            infoEmpty: 'Menampilkan 0 entri',
            infoFiltered: '(dari _MAX_ entri)',
            zeroRecords: 'Survei tidak ditemukan',
            emptyTable: 'Belum ada data survei',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
            aria: {
                orderable: 'Urutkan kolom ini',
                orderableReverse: 'Balik urutan kolom ini',
                paginate: { previous: 'Halaman sebelumnya', next: 'Halaman berikutnya', number: 'Halaman ' },
            },
        },
    });

    search.addEventListener('input', () => table.search(search.value).draw());
    pageLength.addEventListener('change', () => table.page.len(Number(pageLength.value)).draw());
}

function setUpSurveyForm(fields) {
    setUpFormGeolocation(fields);

    const buildingType = fields.elements.tipe_bangunan;
    const submit = fields.querySelector('[data-survey-submit]');
    buildingType.addEventListener('input', () => buildingType.setCustomValidity(''));

    fields.addEventListener('submit', (event) => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }

        if (!buildingType.value.trim()) {
            event.preventDefault();
            buildingType.setCustomValidity('Isi tipe bangunan.');
            buildingType.reportValidity();
            return;
        }

        submit.disabled = true;
    });

    window.addEventListener('pageshow', () => { submit.disabled = false; });
}

const surveyList = document.querySelector('[data-survey-index]');
if (surveyList) {
    const table = surveyList.querySelector('[data-survey-table]');
    if (table) enhanceTable(table);
}

const surveyForm = document.querySelector('[data-survey-form]');
if (surveyForm) setUpSurveyForm(surveyForm);
document.querySelector('[data-survey-confirmation-title]')?.focus();

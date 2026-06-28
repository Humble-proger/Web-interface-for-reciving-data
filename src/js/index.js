import { Template } from './Template.js';

const responseButton = document.getElementById('response-button');
const selector = document.getElementById('selector-service');
const resultContainer = document.getElementById('result-container');
const paginationContainer = document.getElementById('pagination-container');
const template = new Template();
let currentService = '';
let isLoad = false;

/**
 * Load content from APIs
 * @param {int} page Current number of page
 */
async function loadPage(page = null) {
    isLoad = true;
    resultContainer.innerHTML = '<div class="loading">Loading...</div>';
    paginationContainer.innerHTML = '';
    const typeService = currentService;

    if (typeService.length === 0) {
        resultContainer.innerHTML = '<div class="error">Please select a service.</div>';
        isLoad = false;
        return;
    }

    try {
        const responce = await fetch('/content', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                page: page !== null ? page : null,
                service: typeService
            })
        });

        const data = await responce.json();

        if (data.status === false || data.totalPages === 0) {
            resultContainer.innerHTML = '<div class="no-results">No results found.</div>';
            return;
        }
        const html = await template.renderTemplateMany(typeService, data.data);
        resultContainer.innerHTML = html;

        updatePagination(data.totalPages, page || 1);
    } catch (error) 
    {
        console.error('Error fetching content:', error);
        resultContainer.innerHTML = '<div class="error">Error fetching content. Please try again later.</div>';
    }
    finally {
        isLoad = false;
    }
}

/**
 * Create buttons for pagination
*/
function updatePagination(totalPages, currentPage) {
    paginationContainer.innerHTML = '';

    for (let i = 1; i <= totalPages; i++) {
        const pageButton = document.createElement('button');
        pageButton.textContent = i;
        pageButton.classList.add('pagination-button');
        if (i === currentPage) {
            pageButton.classList.add('active');
        }
        pageButton.addEventListener('click', () => {
            loadPage(i);
        });
        paginationContainer.appendChild(pageButton);
    }
}

responseButton.addEventListener('click', async () => {
    currentService = selector.value;
    if (!isLoad) {
        await loadPage();
    }
});
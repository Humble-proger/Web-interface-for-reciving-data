import { Template } from './Template.js';

const responseButton = document.getElementById('response-button');
const selector = document.getElementById('selector-service');
const resultContainer = document.getElementById('result-container');
const paginationContainer = document.getElementById('pagination-container');
const template = new Template();

async function loadPage(page = null) {
    resultContainer.innerHTML = '<div class="loading">Loading...</div>';
    const typeService = selector.value;

    if (typeService.length === 0) {
        resultContainer.innerHTML = '<div class="error">Please select a service.</div>';
        return;
    }

    let uri = `/content?service=${typeService}`;
    if (page !== null) {
        uri += `&page=${page}`;
    }

    try {
        const responce = await fetch(uri);

        const data = await responce.json();

        if (data.articles.length === 0) {
            resultContainer.innerHTML = '<div class="no-results">No results found.</div>';
            return;
        }
        const html = await template.renderTemplateMany(typeService, data.articles);
        console.log(html);
        resultContainer.innerHTML = html;

        updatePagination(data.totalPages, page || 1);
    } catch (error) 
    {
        console.error('Error fetching content:', error);
        resultContainer.innerHTML = '<div class="error">Error fetching content. Please try again later.</div>';
    }
}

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

responseButton.addEventListener('click', async () => await loadPage());
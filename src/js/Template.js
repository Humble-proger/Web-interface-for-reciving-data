/**
 * Work with templates
 */
export class Template {
    constructor() {
        this.templates = {};
        this.cache = new Map();
    }

    /**
     * Load template file by name
     * @param {string} templateName Name of template
     * @returns HTML
     */
    async loadTemplate(templateName) {
        if (this.cache.has(templateName)) {
            return this.cache.get(templateName);
        }

        try {
            const response = await fetch(`./App/Views/templates/${templateName}.html`);
            const templateText = await response.text();
            this.cache.set(templateName, templateText);
            return templateText;
        } catch (error) {
            console.error(`Error loading template: ${templateName}`, error);
            return '';
        }
    }

    /**
     * Load template and insert data by key
     * @param {string} templateName Name of template
     * @param {array} data Associative array with data
     * @returns Prepared HTML text of the element
     */
    async renderTemplate(templateName, data) {
        let templateText = await this.loadTemplate(templateName);
        templateText = templateText.replace(/{{\s*(\w+)\s*}}/g, (match, key) => {
            return data[key] || 'Unknown';
        });
        return templateText;
    }

    /**
     * Render multiple elements using a single template.
     * Insert data to templates by keys
     * @param {string} templateName Name of template
     * @param {*} dataArray Array with data
     * @returns Prepared HTML text with prepared elements
     */
    async renderTemplateMany(templateName, dataArray) {
        const promises = dataArray.map(element => this.renderTemplate(templateName, element));
        const results = await Promise.all(promises);
        return results.join('');
    }
}
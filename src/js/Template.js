export class Template {
    constructor() {
        this.templates = {};
        this.cache = new Map();
    }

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

    async renderTemplate(templateName, data) {
        let templateText = await this.loadTemplate(templateName);
        templateText = templateText.replace(/{{\s*(\w+)\s*}}/g, (match, key) => {
            return data[key] || 'Unknown';
        });
        return templateText;
    }

    async renderTemplateMany(templateName, dataArray) {
        const promises = dataArray.map(element => this.renderTemplate(templateName, element));
        const results = await Promise.all(promises);
        return results.join('');
    }
}
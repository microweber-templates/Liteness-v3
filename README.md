# Liteness — Microweber template (v3)

Thin child of the Base template. This skeleton has no `mw_default_content.zip`
and no template CSS. Frontend owns the default-content zip and the real sections.

## Install (git-clone into a Microweber site)

```bash
git clone https://github.com/microweber-templates/Liteness-v3.git ExtraTemplates/Liteness
php artisan microweber:install --template=Liteness --default-content=0
```

- Package: `microweber-templates/liteness` (type `microweber-template`), a child of **Base**.
- The index view extends `templates.base::layouts.master` and includes one Base header layout.

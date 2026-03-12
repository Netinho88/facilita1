Guia de assets locais (fallback/offline)

Estrutura:

- `public/assets/css/`
- `public/assets/js/`
- `public/assets/fonts/`
- `public/assets/icons/`

Arquivos locais provisionados:

- JS: `tailwindcss.js`, `alpine.min.js`, `lucide.min.js`, `leaflet.min.js`, `chart.umd.min.js`, `bootstrap.bundle.min.js`
- CSS: `leaflet.min.css`, `bootstrap.min.css`, `fontawesome.min.css`
- Fonts: Inter latin (`300/400/500/600/700` woff2)
- Icons: `facilita.svg`

Comportamento:

- Modo `hybrid`: tenta CDN primeiro e aplica fallback local automatico.
- Modo `local`: sempre usa arquivos locais.
- Modo `cdn`: prioriza CDN (com fallback de runtime para libs criticas).

A configuracao e feita via:

- `.env`: `USE_CDN`, `FRONTEND_ASSET_MODE`, `ENABLE_SERVICE_WORKER`, `ENABLE_ASSET_PRELOAD`
- Painel admin: `/admin/settings/system`

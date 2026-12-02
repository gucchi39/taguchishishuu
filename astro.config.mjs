// @ts-check
import { defineConfig } from 'astro/config';

import tailwindcss from '@tailwindcss/vite';
import sitemap from '@astrojs/sitemap';

// https://astro.build/config
// 公開先ごとに住所を切り替える。
// 何も指定しなければ、今の確認用サイト（GitHub Pages）の住所でビルドする。
// 本番（iCLUSTA+）用にビルドするときは SITE_URL と BASE_PATH を指定する（例：SITE_URL=https://example.co.jp BASE_PATH=/）
const site = process.env.SITE_URL || 'https://gucchi39.github.io';
const base = process.env.BASE_PATH || '/taguchishishuu';

export default defineConfig({
  site,
  base,
  integrations: [sitemap()],
  vite: {
    plugins: [tailwindcss()]
  }
});
<!doctype html>
<html lang="zh-CN" class="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,minimum-scale=1,user-scalable=no" />
  <title>{{$title}}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@php
  // 用静态资源的 mtime+size 做指纹：每次构建产物变化，URL 就变，CDN 与浏览器缓存自动失效。
  // 不能用 $version：同一天多次部署 getCurrentVersion() 不会变，Cloudflare 会一直回旧文件。
  $assetDir = public_path('theme/' . $theme . '/assets/');
  $assetSig = @filemtime($assetDir . 'umi.js') . '|' . @filesize($assetDir . 'umi.js')
      . '|' . @filemtime($assetDir . 'xigua.css') . '|' . @filesize($assetDir . 'xigua.css')
      . '|' . @filemtime($assetDir . 'xigua.js') . '|' . @filesize($assetDir . 'xigua.js');
  $assetVer = substr(md5((string) $assetSig), 0, 10);
@endphp
  <link rel="stylesheet" href="/theme/{{$theme}}/assets/xigua.css?v={{$assetVer}}" />
  <script defer src="/theme/{{$theme}}/assets/xigua.js?v={{$assetVer}}"></script>
</head>
<style>
  .markdown-body { white-space: pre-line; }
  .markdown-body p { margin: 0 0 .55rem; }
  .n-button.n-button--primary-type {
    opacity: 1 !important;
    filter: none !important;
    color: #fff !important;
    background: #7c3aed !important;
    border-color: #7c3aed !important;
    font-weight: 700 !important;
    box-shadow: 0 8px 18px rgba(124, 92, 255, .28) !important;
  }
  .n-button.n-button--primary-type .n-button__content { color: #fff !important; }
  .n-button.n-button--primary-type:hover { background: #6d28d9 !important; }
  #vpscs-landing { display: none; min-height: 100vh; color: #f2f5f2; background: #0b100e; font-family: Inter, system-ui, sans-serif; color-scheme: dark; }
  body.vpscs-landing-mode #vpscs-landing { display: block; }
  body.vpscs-landing-mode #app { display: none; }
  .vl-wrap { width: min(1120px, calc(100% - 40px)); margin: auto; }
  .vl-top { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid #26322c; background: rgba(11,16,14,.9); backdrop-filter: blur(14px); }
  .vl-top-in { height: 68px; display: flex; align-items: center; justify-content: space-between; }
  .vl-brand { display: flex; align-items: center; gap: 10px; color: #f4f7f4; font-size: 20px; font-weight: 800; text-decoration: none; }
  .vl-mark { width: 28px; height: 28px; border: 7px solid #d9f8e5; border-right-color: #48b77a; border-radius: 50%; transform: rotate(-20deg); }
  .vl-actions, .vl-cta { display: flex; gap: 12px; align-items: center; }
  .vl-head-right { display: flex; gap: 12px; align-items: center; }
  .vl-lang { min-height: 38px; padding: 0 14px; border: 1px solid #31433a; border-radius: 9px; color: #d9e7df; background: #17231d; font-size: 14px; font-weight: 700; cursor: pointer; transition: border-color .15s ease, color .15s ease; }
  .vl-lang:hover { border-color: #4fbd80; color: #9ce4bb; }
  .vl-link { color: #d9e7df; text-decoration: none; font-weight: 600; }
  .vl-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 22px; border-radius: 10px; color: #06100a; background: #4fbd80; text-decoration: none; font-weight: 800; transition: transform .2s, background .2s; }
  .vl-btn:hover { transform: translateY(-1px); background: #69d297; }
  .vl-btn-soft { color: #e5f4eb; background: #17231d; border: 1px solid #31433a; }
  .vl-hero { padding: 92px 0 78px; background: radial-gradient(circle at 75% 20%, #183526 0, transparent 35%), #0b100e; }
  .vl-hero-in { display: grid; grid-template-columns: 1.1fr .9fr; gap: 72px; align-items: center; }
  .vl-eyebrow { display: inline-flex; gap: 8px; align-items: center; padding: 8px 12px; border-radius: 999px; color: #9ce4bb; background: #173426; font-weight: 700; }
  .vl-dot { width: 8px; height: 8px; border-radius: 50%; background: #4fbd80; }
  .vl-title { margin: 22px 0 18px; font-size: clamp(42px, 7vw, 76px); line-height: 1.02; letter-spacing: -.05em; }
  .vl-lead { max-width: 620px; color: #a8b9af; font-size: 18px; line-height: 1.8; }
  .vl-cta { margin-top: 30px; }
  .vl-platforms { margin-top: 18px; color: #82988c; }
  .vl-phone { width: min(330px, 100%); margin: auto; padding: 18px; border: 10px solid #243128; border-radius: 38px; background: #121a16; box-shadow: 0 30px 80px rgba(0,0,0,.38); }
  .vl-phone-top { display: flex; gap: 8px; align-items: center; font-weight: 800; }
  .vl-mini-card { margin-top: 34px; padding: 22px; border-radius: 20px; color: #fff; background: linear-gradient(145deg,#142018,#245b3b); }
  .vl-mini-label { color: #a9d9bd; font-size: 13px; }
  .vl-mini-plan { min-height: 48px; font-weight: 750; }
  .vl-bar { height: 8px; border-radius: 20px; background: rgba(255,255,255,.2); overflow: hidden; }
  .vl-bar span { display: block; width: 36%; height: 100%; background: #65cf91; }
  .vl-mini-button { margin-top: 22px; padding: 11px; border-radius: 10px; color: #06100a; text-align: center; background: #4fbd80; }
  .vl-section { padding: 82px 0; }
  .vl-soft { background: #141c18; }
  .vl-center { text-align: center; }
  .vl-h2 { margin: 0 0 14px; font-size: clamp(30px,4vw,44px); letter-spacing: -.035em; }
  .vl-sub { margin: 0 auto 38px; max-width: 660px; color: #9aada2; font-size: 17px; line-height: 1.7; }
  .vl-features { display: grid; grid-template-columns: repeat(4,1fr); gap: 18px; padding: 0; list-style: none; }
  .vl-plans { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; padding: 0; list-style: none; }
  .vl-feature, .vl-plan, .vl-step, .vl-region { padding: 26px; border: 1px solid #29362f; border-radius: 18px; background: #121916; }
  .vl-plan { min-height: 430px; display: flex; flex-direction: column; border-color: #00a878; background: #17191d; box-shadow: 0 18px 45px rgba(0,0,0,.22); }
  .vl-plan:nth-child(3n+2) { border-color: #ff9d00; }
  .vl-plan:nth-child(3n) { border-color: #9b20e8; }
  .vl-feature-icon { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 12px; color: #9ce4bb; background: #193526; font-size: 22px; }
  .vl-feature h3, .vl-plan h3 { margin: 18px 0 10px; font-size: 20px; }
  .vl-feature p, .vl-plan-desc { color: #9aada2; line-height: 1.7; white-space: pre-line; }
  .vl-kind { display: inline-flex; padding: 5px 9px; border-radius: 999px; color: #9ce4bb; background: #193526; font-size: 13px; font-weight: 700; }
  .vl-price { margin: 22px 0 5px; font-size: 30px; font-weight: 850; }
  .vl-price-note { min-height: 44px; color: #91a399; font-size: 14px; line-height: 1.5; }
  .vl-plan .vl-btn { width: 100%; box-sizing: border-box; }
  .vl-plan-benefits { min-height: 150px; margin: 18px 0; padding: 0; color: #c4cbd2; list-style: none; line-height: 1.8; }
  .vl-plan .vl-price-note { margin-top: auto; }
  .vl-plan .vl-btn { margin-top: 16px; min-height: 54px; border-radius: 14px; }
  .vl-plan:nth-child(3n+2) .vl-btn { background: #ff9d00; }
  .vl-plan:nth-child(3n) .vl-btn { background: #8e17d8; color: #fff; }
  .vl-empty { grid-column: 1/-1; padding: 30px; text-align: center; color: #93a49a; }
  .vl-final { padding: 58px; border-radius: 24px; color: #06100a; text-align: center; background: #52ba7d; }
  .vl-final .vl-btn { color: #dff8e9; background: #07100c; }
  .vl-foot { padding: 30px 0; border-top: 1px solid #26322c; color: #82958a; }
  .vl-foot-in { display: grid; grid-template-columns: 1fr auto 1fr; gap: 18px; align-items: center; }
  .vl-foot-in > :last-child { justify-self: end; }
  .vl-version { padding: 5px 10px; border: 1px solid #2b3a32; border-radius: 999px; color: #9fb2a7; background: #111814; font-size: 12px; letter-spacing: .04em; }
  .vl-steps { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; padding: 0; list-style: none; }
  .vl-step-n { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 13px; color: #07100b; background: #4fbd80; font-weight: 900; }
  .vl-step h3 { margin: 18px 0 8px; }
  .vl-step p { margin: 0; color: #9aada2; line-height: 1.7; }
  .vl-regions-wrap { display: grid; grid-template-columns: .75fr 1.25fr; gap: 70px; align-items: center; }
  .vl-regions { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; padding: 0; list-style: none; }
  .vl-region { padding: 16px; display: grid; grid-template-columns: 48px 1fr; gap: 4px 12px; }
  .vl-cc { grid-row: 1/3; display: grid; place-items: center; border-radius: 12px; color: #93e1b3; background: #193526; font-weight: 900; }
  .vl-region-name { font-weight: 800; }
  .vl-region-count { color: #91a399; font-size: 14px; }
  .vl-plan-filter { width: max-content; max-width: 100%; margin: 0 auto 32px; padding: 6px; display: flex; gap: 6px; border: 1px solid #3a2b35; border-radius: 999px; background: #1b1118; }
  .vl-filter-btn { min-height: 42px; padding: 0 22px; border: 0; border-radius: 999px; color: #d7cbd3; background: transparent; cursor: pointer; font-size: 16px; }
  .vl-filter-btn.is-active { color: #fff; background: #e64e91; box-shadow: 0 8px 24px rgba(230,78,145,.3); }
  /* The native shelf is replaced by the shared theme shelf.  Keep several
   * selectors here: the app occasionally re-renders the grid and some builds
   * add a wrapper that would otherwise restore the original grid. */
  body.vpscs-shelf-mode .card-container,
  body.vpscs-shelf-mode .card-container > .card-item,
  html body.vpscs-shelf-mode .card-container,
  body.vpscs-shelf-mode [data-vpscs-native-grid] { display: none !important; }
  .vpscs-plan-shelf .vl-plan { cursor: pointer; transition: transform .2s, border-color .2s; }
  .vpscs-plan-shelf .vl-plan:hover { transform: translateY(-2px); }
  .vpscs-plan-shelf .vl-btn { width: 100%; border: 0; cursor: pointer; font-family: inherit; font-size: 16px; }
  .vl-plan-benefits .is-off { color: #6b7280; }

  /* 用户中心「购买订阅」：与着陆页同一套居中版式，周期 / 一次性分成上下两组 */
  .vpscs-shelf { width: min(1120px, 100%); margin: 0 auto; padding: 6px 16px 46px; box-sizing: border-box; }
  .vpscs-shelf-head { max-width: 720px; margin: 10px auto 30px; text-align: center; }
  .vpscs-shelf-head .vl-h2 { margin: 0 0 10px; }
  .vpscs-shelf-head .vl-sub { margin: 0 auto 22px; }
  .vpscs-shelf-head .vl-plan-filter { margin-bottom: 0; }
  .vpscs-shelf-group { margin: 0 0 40px; }
  .vpscs-shelf-group:last-child { margin-bottom: 0; }
  .vpscs-shelf-group-title { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin: 0 2px 16px; color: #eef4f0; font-size: 20px; font-weight: 800; letter-spacing: -.02em; }
  .vpscs-shelf-group-title > span { color: #82958a; font-size: 13px; font-weight: 500; letter-spacing: 0; }
  .vpscs-shelf-group .vl-plans { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .vpscs-shelf .vl-plan { min-height: 0; }
  .vpscs-shelf .vl-plan-benefits { min-height: 120px; }
  body.vpscs-plan-page .vpscs-native-heading,
  body.vpscs-plan-page #app .vpscs-native-filter { display: none !important; }
  @media (max-width: 1000px) { .vpscs-shelf-group .vl-plans { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 680px) {
    .vpscs-shelf { padding: 4px 14px 34px; }
    .vpscs-shelf-group .vl-plans { grid-template-columns: 1fr; }
    .vpscs-shelf-group-title { font-size: 17px; }
  }

  /* 用户个人中心：钱包 / 修改密码 / 通知 / 重置订阅 四张卡片一行 4 列横向排列 */
  body.vpscs-profile-page section.cus-scroll-y {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    align-content: start;
    align-items: stretch;
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 20px 18px 46px;
    box-sizing: border-box;
  }
  body.vpscs-profile-page section.cus-scroll-y > .n-card { margin-top: 0 !important; }
  body.vpscs-profile-page section.cus-scroll-y > .n-back-top-placeholder { grid-column: 1 / -1; height: 0; min-height: 0; }
  /* 卡片里的表单占满栏宽，不再留 500px 硬上限 */
  body.vpscs-profile-page section.cus-scroll-y .max-w-125 { max-width: none; }
  /* 钱包卡片内容上下收紧凑一点 */
  body.vpscs-profile-page section.cus-scroll-y > .n-card:nth-child(1) .n-card__content > div:first-child { margin: 4px 0 6px; }
  /* 重置订阅卡片里的选择框占满栏宽 */
  body.vpscs-profile-page section.cus-scroll-y .vpscs-reset-pick { max-width: none; }
  @media (max-width: 1280px) {
    body.vpscs-profile-page section.cus-scroll-y { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 760px) {
    body.vpscs-profile-page section.cus-scroll-y { grid-template-columns: 1fr; }
  }
  /* 重置订阅的订阅选择框（深浅主题都适配） */
  /* 标签在上、选择框在下独占整行：商品名再长也不会被标签挤掉 */
  .vpscs-reset-pick { display: flex; flex-direction: column; align-items: stretch; gap: 8px; margin: 2px 0 14px; max-width: 560px; font-size: 13px; }
  .vpscs-reset-pick > span { color: rgba(128, 128, 128, .95); }
  .vpscs-reset-pick select { display: block; width: 100%; min-width: 0; min-height: 36px; padding: 0 10px; border: 1px solid rgba(128, 128, 128, .45); border-radius: 8px; background: rgba(128, 128, 128, .08); color: inherit; font-size: 13px; outline: none; }
  /* 原生下拉展开后的选项：显式指定深底浅字，避免浅色文字落在浅色底上看不清 */
  .vpscs-reset-pick option { background: #23252e; color: #e6e8f0; }
  .vpscs-reset-note { margin-top: 10px; min-height: 18px; font-size: 13px; color: #34c37a; }

  /* 套餐详情：付款周期提到页面最顶部整行横向排列，勾选态用圆形对号表达 */
  .vpscs-period-top { margin: 18px 0 0 !important; }
  .vpscs-period-top .n-card__content { display: grid !important; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; padding: 14px 16px !important; }
  .vpscs-period-top .n-card__content hr { display: none !important; }
  .vpscs-period-top .n-card__content > div { min-width: 0; box-sizing: border-box; }
  .vpscs-period-row { width: 100%; box-sizing: border-box; display: grid !important; grid-template-columns: auto minmax(0, 1fr) auto; align-items: center; gap: 6px; padding: 10px 11px !important; border-radius: 12px !important; border-width: 1px !important; border-color: #2c3b33 !important; background: #141b17; white-space: nowrap; transition: background .18s ease, border-color .18s ease; }
  .vpscs-period-row::before { content: ''; width: 16px; height: 16px; box-sizing: border-box; border-radius: 50%; border: 1.5px solid #46584d; background: transparent; }
  .vpscs-period-row[class~="border-primary"] { background: #16241c !important; border-color: #4fbd80 !important; }
  .vpscs-period-row[class~="border-primary"]::before { content: '✓'; display: grid; place-items: center; color: #06100a; border-color: #4fbd80; background: #4fbd80; font-size: 11px; font-weight: 900; line-height: 1; }
  /* 长套餐名（如「流量重置包」）在 150px 的格子里不能被价格挤掉 */
  .vpscs-period-row > div:first-child { min-width: 0; font-size: 12px !important; white-space: nowrap !important; overflow: hidden; text-overflow: ellipsis; }
  .vpscs-period-row > div:last-child { min-width: 0; font-size: 14px !important; white-space: nowrap !important; flex-shrink: 0; }
  @media (max-width: 680px) { .vpscs-period-top .n-card__content { grid-template-columns: 1fr; } }
  /* 着陆页「客户端下载」区块：只在后台填了下载地址时显示对应系统 */
  .vl-dl-section { padding: 0; }
  .vl-dl-card { box-sizing: border-box; width: 100%; max-width: 430px; padding: 22px; border: 1px solid #2b3a32; border-radius: 22px; background: radial-gradient(circle at 88% 12%, #16301f 0, transparent 46%), #121916; }
  .vl-dl-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
  .vl-dl-head .vl-h2 { margin: 0; font-size: 20px; }
  .vl-dl-head .vl-sub { margin: 0; max-width: none; text-align: left; }
  .vl-dl-ver { flex: 0 0 auto; padding: 7px 13px; border: 1px solid #2b6b45; border-radius: 999px; color: #9ce4bb; background: #12281c; font-size: 13px; font-weight: 750; letter-spacing: .02em; }
  .vl-dl-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px; margin: 0; padding: 0; list-style: none; }
  .vl-dl-item { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border: 1px solid #2b3a32; border-radius: 16px; background: #0f1613; }
  .vl-dl-ico { flex: 0 0 44px; width: 44px; height: 44px; display: grid; place-items: center; border-radius: 12px; color: #9ce4bb; background: #19301f; font-size: 21px; }
  .vl-dl-meta { flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 3px; }
  .vl-dl-name { font-size: 16px; font-weight: 800; color: #edf5f0; }
  .vl-dl-note { color: #90a498; font-size: 13px; line-height: 1.5; }
  .vl-dl-btn { flex: 0 0 auto; min-height: 42px; padding: 0 20px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; color: #06100a; background: #4fbd80; font-weight: 800; text-decoration: none; white-space: nowrap; transition: background .18s ease, transform .18s ease; }
  .vl-dl-btn:hover { background: #69d297; transform: translateY(-1px); }
  @media (max-width: 820px) {
    .vl-hero-in { grid-template-columns: 1fr; text-align: center; }
    .vl-lead { margin-inline: auto; }
    .vl-cta { justify-content: center; }
    .vl-features, .vl-plans, .vl-steps, .vl-regions { grid-template-columns: 1fr; }
    .vl-regions-wrap { grid-template-columns: 1fr; gap: 28px; }
    .vl-phone { display: none; }
    .vl-hero { padding: 64px 0; }
    .vl-section { padding: 58px 0; }
    .vl-final { padding: 38px 22px; }
    .vl-foot-in { grid-template-columns: 1fr; text-align: center; }
    .vl-foot-in > :last-child { justify-self: center; }
    .vl-dl-section { padding: 0; }
    .vl-dl-card { padding: 18px; }
    .vl-dl-item { flex-wrap: wrap; }
    .vl-dl-btn { width: 100%; }
  }

  /* 用户端整体换成着陆页同款深绿风格（#0b100e + 绿色光晕） */
  html.dark body,
  html.dark #app,
  html.dark #app .n-config-provider {
    background: radial-gradient(circle at 50% 12%, rgba(42, 104, 70, .24), transparent 34%), #0b100e !important;
    color: #edf5f0 !important;
  }
  html.dark #app .n-layout,
  html.dark #app .n-layout-content,
  html.dark #app .n-layout-scroll-container { background: transparent !important; }
  html.dark #app .n-layout-sider,
  html.dark #app .n-layout-sider .n-layout-sider-scroll-container {
    background: rgba(12, 19, 15, .94) !important;
    border-right: 1px solid #26322c !important;
  }
  html.dark #app .n-card,
  html.dark #app .n-card-header,
  html.dark #app .n-card__content {
    background: rgba(18, 25, 22, .96) !important;
    border-color: #29362f !important;
  }
  html.dark #app header,
  html.dark #app .n-layout-header,
  html.dark #app .flex.items-center.bg-white.px-4 {
    background: rgba(11, 16, 14, .9) !important;
    border-bottom: 1px solid #26322c !important;
  }
  html.dark #app .n-input,
  html.dark #app .n-input-wrapper,
  html.dark #app .n-base-selection,
  html.dark #app .n-select {
    --n-color: #0f1713 !important;
    --n-color-focus: #111c16 !important;
    --n-border: 1px solid #34463c !important;
    --n-border-hover: 1px solid #4fbd80 !important;
    --n-border-focus: 1px solid #4fbd80 !important;
    --n-text-color: #edf5f0 !important;
    --n-placeholder-color: #74877c !important;
    background: #0f1713 !important;
  }
  /* 侧栏站点名：可点击回着陆页 */
  html.dark #app .n-layout-sider .title-text { cursor: pointer; transition: color .15s ease; }
  html.dark #app .n-layout-sider .title-text:hover { color: #70d79d !important; }
  /* 语言菜单：只留简体中文/English，CSS 在首次绘制前隐藏其余项，避免展开瞬间闪现 */
  .n-base-select-menu[data-vpscs-lang-menu] .n-base-select-menu-option-wrapper > .n-base-select-option:nth-child(n+2):not(:nth-child(3)) { display: none !important; }
  .n-base-select-menu[data-vpscs-lang-menu] { --n-height: calc(var(--n-option-height) * 2) !important; }
  /* 登录页标题/副标题：SPA 路由切换后仍保持亮色，避免在深绿背景上变暗看不清 */
  body[data-xg-route="/login"] #app .text-4xl,
  body[data-xg-route="/login"] #app .max-w-md h1,
  body[data-xg-route="/login"] #app .max-w-md h2 { color: #edf5f0 !important; }
  /* 登录卡片底部「注册/忘记密码/语言」栏：--n-color-embedded 变量在 SPA 切换后会残留浅色，固定为深色 */
  body[data-xg-route="/login"] #app .max-w-md [class*="bg-[--n-color-embedded]"] {
    background: #121916 !important;
    color: #b9c9be !important;
  }
  /* 登录页公告框：有公告才由脚本插入，无公告时页面不出现该区域。 */
  body[data-xg-route="/login"] #app .max-w-md > .vpscs-login-notice {
    margin: 0 20px 18px;
    padding: 13px 15px;
    border: 1px solid #28382f;
    border-radius: 10px;
    background: rgba(15, 24, 19, .96) !important;
    color: #c9d8cd;
    box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
    font-size: 13px;
    line-height: 1.7;
  }
  body[data-xg-route="/login"] #app .max-w-md > .vpscs-login-notice + .vpscs-login-notice { margin-top: -8px; }
  body[data-xg-route="/login"] #app .vpscs-login-notice h3 { margin: 0 0 6px; font-size: 13px; font-weight: 700; color: #7fe0a5; }
  body[data-xg-route="/login"] #app .vpscs-login-notice p { margin: 0; white-space: pre-wrap; word-break: break-word; color: #b9c9be; }
  /* 仪表盘不展示主题自带的公告轮播（公告只在登录页公告框展示） */
  #app .n-card.w-full.cursor-pointer.overflow-hidden.rounded-md.text-white:has(.n-carousel) { display: none !important; }
  /* ===== 用户端公告铃铛 + 公告内容弹窗 ===== */
  #app header .vpscs-bell-wrap { position: relative; display: inline-flex; align-items: center; margin-right: 20px; }
  #app header .vpscs-bell-btn {
    position: relative; display: inline-flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; padding: 0; border: 0; border-radius: 8px; cursor: pointer;
    color: rgba(255,255,255,.88); background: transparent; transition: background .15s ease;
  }
  #app header .vpscs-bell-btn:hover { background: rgba(112,215,157,.16); }
  html:not(.dark) #app header .vpscs-bell-btn { color: #334155; }
  html:not(.dark) #app header .vpscs-bell-btn:hover { background: rgba(15,23,42,.08); }
  #app header .vpscs-bell-btn svg { width: 18px; height: 18px; }
  #app header .vpscs-bell-badge {
    position: absolute; top: -4px; right: -6px; min-width: 16px; height: 16px; padding: 0 4px;
    border-radius: 8px; background: #ef4444; color: #fff; font-size: 10px; line-height: 16px;
    text-align: center; font-weight: 700; box-sizing: border-box;
  }
  .vpscs-bell-panel {
    position: absolute; top: 38px; right: -8px; z-index: 9000; width: 300px; max-height: 420px;
    overflow: auto; padding: 6px; border-radius: 12px; border: 1px solid #2b3a31;
    background: #121a16; box-shadow: 0 18px 48px rgba(0,0,0,.5); color: #edf5f0;
  }
  .vpscs-bell-item {
    display: block; width: 100%; text-align: left; padding: 10px 12px; margin: 0;
    border: 0; border-radius: 8px; background: transparent; color: #c9d8cd;
    font-size: 13px; line-height: 1.5; cursor: pointer;
  }
  .vpscs-bell-item:hover { background: rgba(112,215,157,.12); }
  .vpscs-bell-item.is-unread { color: #fff; font-weight: 600; }
  .vpscs-bell-item .vpscs-bell-dot { display: inline-block; width: 6px; height: 6px; margin-right: 8px; border-radius: 50%; background: #ef4444; vertical-align: middle; }
  .vpscs-bell-empty { padding: 18px 12px; text-align: center; color: #74877c; font-size: 13px; }
  /* 公告内容弹窗 */
  .vpscs-na-mask { position: fixed; inset: 0; z-index: 10000; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(0,0,0,.62); backdrop-filter: blur(3px); }
  .vpscs-na-mask.is-open { display: flex; }
  .vpscs-na-box { position: relative; width: min(520px, 100%); max-height: 80vh; display: flex; flex-direction: column; overflow: hidden; border-radius: 16px; border: 1px solid #2b3a31; background: #121a16; color: #edf5f0; box-shadow: 0 30px 80px rgba(0,0,0,.6); }
  .vpscs-na-head { padding: 20px 48px 8px 22px; font-size: 17px; font-weight: 800; line-height: 1.5; }
  .vpscs-na-body { padding: 6px 22px 16px; overflow: auto; font-size: 14px; line-height: 1.85; color: #c9d8cd; white-space: pre-wrap; word-break: break-word; }
  .vpscs-na-close {
    position: absolute; top: 10px; right: 12px; width: 32px; height: 32px; padding: 0;
    border: 0; border-radius: 8px; background: transparent; color: #9fb0a5;
    font-size: 22px; line-height: 32px; text-align: center; cursor: pointer;
  }
  .vpscs-na-close:hover { background: rgba(255,255,255,.09); color: #fff; }
  .vpscs-na-foot { display: flex; justify-content: center; gap: 12px; padding: 14px 22px 22px; }
  .vpscs-na-ok { min-width: 120px; padding: 10px 24px; border: 0; border-radius: 9px; background: #2f9e68; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
  .vpscs-na-ok:hover { background: #35b075; }
  .vpscs-na-next { min-width: 120px; padding: 10px 24px; border: 1px solid #3aa771; border-radius: 9px; background: transparent; color: #7fe0a5; font-size: 14px; font-weight: 700; cursor: pointer; }
  .vpscs-na-next:hover { background: rgba(47,158,104,.16); }
  /* 登录页输入框：防止浏览器自动填充(autofill)浅色底覆盖深色主题造成曝光 */
  #app input:-webkit-autofill,
  #app input:-webkit-autofill:focus,
  #app input:-webkit-autofill:hover,
  #app input:-webkit-autofill:active {
    -webkit-text-fill-color: #edf5f0 !important;
    -webkit-box-shadow: 0 0 0 1000px #0f1713 inset !important;
    box-shadow: 0 0 0 1000px #0f1713 inset !important;
    caret-color: #edf5f0;
  }
</style>
<script>
  // 用户端固定深色风格：SPA 在路由切换/主题切换时会移除 html.dark，
  // 使下方所有 html.dark 前缀样式（背景、标题、输入框）失效造成曝光。
  // 这里用 MutationObserver 保证 dark class 始终存在。
  (function () {
    var html = document.documentElement;
    function keepDark() { if (!html.classList.contains('dark')) html.classList.add('dark'); }
    keepDark();
    try {
      new MutationObserver(keepDark).observe(html, { attributes: true, attributeFilter: ['class'] });
    } catch (_) {}
    window.setInterval(keepDark, 500);
  })();
</script>
<script>
  (function () {
    var siteName = @json($title);
    // 语言状态由 SPA 存在 VUE_NAIVE_LOCALE（JSON：{"value":"en-US"}）里。
    // 注入的自定义界面统一用这两个助手跟随中英文切换。
    window.vpscsLocale = function () {
      try {
        var raw = localStorage.getItem('VUE_NAIVE_LOCALE');
        if (raw) {
          var parsed = JSON.parse(raw);
          if (parsed && parsed.value) return String(parsed.value);
        }
      } catch (_) {}
      return document.documentElement.lang || 'zh-CN';
    };
    window.vpscsIsEn = function () { return /^en/i.test(window.vpscsLocale()); };
    window.vpscsT = function (zh, en) { return window.vpscsIsEn() ? en : zh; };

    // 右上角语言下拉是 SPA 内置的 8 语言列表（不走 settings.i18n）。
    // 旧做法是每 500ms 轮询一次，展开瞬间会先闪出全部 8 种语言；
    // 现在用 MutationObserver 在菜单插入文档后的微任务里立刻打标记，
    // 由 CSS 在浏览器首次绘制前就隐藏其它语言（见上方 style）。
    function markLangMenu(menu) {
      if (!menu || menu.nodeType !== 1 || !menu.classList || !menu.classList.contains('n-base-select-menu')) return;
      if (menu.getAttribute('data-vpscs-lang-menu')) return;
      var opts = menu.querySelectorAll('.n-base-select-menu-option-wrapper > .n-base-select-option');
      if (opts.length !== 8) return; // 只认语言菜单的 8 项结构，避免误伤订阅等其它下拉
      if ((opts[0].textContent || '').trim() !== '简体中文' || (opts[2].textContent || '').trim() !== 'English') return;
      menu.setAttribute('data-vpscs-lang-menu', '1');
      menu.style.setProperty('--n-height', 'calc(var(--n-option-height) * 2)', 'important');
    }
    function scanLangMenus(root) {
      if (!root || root.nodeType !== 1) return;
      markLangMenu(root);
      var menus = root.querySelectorAll ? root.querySelectorAll('.n-base-select-menu') : [];
      Array.prototype.forEach.call(menus, markLangMenu);
    }
    var langObserver = new MutationObserver(function (mutations) {
      Array.prototype.forEach.call(mutations, function (m) {
        Array.prototype.forEach.call(m.addedNodes || [], function (node) {
          if (node.nodeType === 1) scanLangMenus(node);
        });
      });
    });
    langObserver.observe(document.documentElement, { childList: true, subtree: true });
    setInterval(function () { scanLangMenus(document); }, 500); // 兜底：SPA 重绘后补标记

    document.addEventListener('click', function (event) {
      var node = event.target && event.target.closest ? event.target.closest('.n-layout-sider .title-text') : null;
      if (!node || (node.textContent || '').trim() !== siteName) return;
      event.preventDefault();
      event.stopPropagation();
      location.href = '/';
    }, true);
  })();
</script>
<script>
  (function () {
    'use strict';
    var notices = [], loaded = false, busy = false;

    function isEnglish() {
      return typeof window.vpscsIsEn === 'function' ? window.vpscsIsEn() : /^en/i.test(document.documentElement.lang || '');
    }

    function load() {
      if (loaded || busy) return;
      busy = true;
      fetch('/api/v1/guest/notice/login', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(function (response) { return response.json().catch(function () { return {}; }); })
        .then(function (payload) {
          loaded = true;
          notices = (payload && payload.data) || [];
          paint();
        })
        .catch(function () { busy = false; });
    }

    function loginCard() {
      if ((document.body.getAttribute('data-xg-route') || '') !== '/login') return null;
      var card = document.querySelector('#app .n-card');
      if (!card || !card.querySelector('input[type="email"]') || !card.querySelector('input[type="password"]')) return null;
      return card;
    }

    function paint() {
      var card = loginCard();
      if (!card) {
        // SPA 切到仪表盘/套餐等页面时，登录卡片里的公告节点必须一并清掉，
        // 否则 Vue 复用 DOM 会让公告框残留到仪表盘。
        Array.prototype.forEach.call(document.querySelectorAll('#app .vpscs-login-notice'), function (node) { node.remove(); });
        return;
      }
      var en = isEnglish();
      var existing = card.querySelectorAll(':scope > .vpscs-login-notice');
      var wanted = notices.filter(function (item) {
        return item && String(item.content || (en ? item.content_en : '') || '').trim();
      });
      var unchanged = existing.length === wanted.length;
      if (unchanged) {
        Array.prototype.forEach.call(existing, function (node, index) {
          if (node.dataset.vpscsLang !== (en ? 'en' : 'zh') || Number(node.dataset.vpscsId) !== Number(wanted[index].id)) unchanged = false;
        });
      }
      if (unchanged) return;
      Array.prototype.forEach.call(existing, function (node) { node.remove(); });
      wanted.forEach(function (item) {
        var title = en ? (item.title_en || item.title) : (item.title || item.title_en);
        var content = en ? (item.content_en || item.content) : (item.content || item.content_en);
        var box = document.createElement('div');
        box.className = 'vpscs-login-notice';
        box.dataset.vpscsLang = en ? 'en' : 'zh';
        box.dataset.vpscsId = item.id;
        var heading = document.createElement('h3');
        heading.textContent = title || '';
        var body = document.createElement('p');
        body.textContent = content || '';
        box.appendChild(heading);
        box.appendChild(body);
        card.appendChild(box);
      });
    }

    // 仪表盘主题自带的公告轮播卡片（橙色「公告」标签）不展示：公告只在登录页公告框显示。
    // 该卡片由 SPA 渲染，用 data-v 属性 + 结构组合精确定位，避免误伤其他 n-card。
    function hideDashboardNoticeCarousel() {
      var cards = document.querySelectorAll('#app .n-card.w-full.cursor-pointer.overflow-hidden.rounded-md.text-white');
      Array.prototype.forEach.call(cards, function (card) {
        if (!card.querySelector('.n-carousel')) return;
        card.style.setProperty('display', 'none', 'important');
      });
    }

    function boot() {
      load();
      window.setInterval(function () { load(); paint(); hideDashboardNoticeCarousel(); }, 900);
      var app = document.getElementById('app');
      if (app) new MutationObserver(function () { paint(); hideDashboardNoticeCarousel(); }).observe(app, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
    else boot();
  })();
</script>
<script>
  // 用户端公告铃铛：右上角铃铛列出公告标题，点标题弹窗看内容；
  // 管理员新发公告后，用户登录进入已登录页面时自动居中弹窗，底部「我知道了」。
  (function () {
    'use strict';
    var READ_KEY = 'VUE_NAIVE_NOTICE_READ_IDS';
    var LIST_KEY = 'VUE_NAIVE_NOTICE_SEEN_IDS';
    var notices = [], bell = null, panel = null, modal = null, queue = [], popped = false;

    function en() { return window.vpscsIsEn ? window.vpscsIsEn() : false; }
    function T(zh, ee) { return window.vpscsT ? window.vpscsT(zh, ee) : (en() ? ee : zh); }
    function titleOf(n) { return en() ? (n.title_en || n.title) : (n.title || n.title_en); }
    function contentOf(n) { return en() ? (n.content_en || n.content) : (n.content || n.content_en); }

    function token() {
      var raw = '';
      try {
        for (var i = 0; i < localStorage.length; i += 1) {
          var k = localStorage.key(i) || '';
          if (k.toUpperCase() === 'VUE_NAIVE_ACCESS_TOKEN') { raw = localStorage.getItem(k) || ''; break; }
        }
      } catch (_) {}
      if (!raw) raw = localStorage.getItem('access_token') || '';
      var t = raw;
      try {
        var saved = JSON.parse(raw);
        if (saved && typeof saved === 'object') {
          if (saved.expire && Number(saved.expire) <= Date.now()) return '';
          t = typeof saved.value === 'string' ? saved.value : '';
        }
      } catch (_) {}
      return typeof t === 'string' ? t : '';
    }

    function readIds() { try { var a = JSON.parse(localStorage.getItem(READ_KEY) || '[]'); return Array.isArray(a) ? a : []; } catch (_) { return []; } }
    function markRead(id) {
      var a = readIds();
      if (a.indexOf(id) < 0) a.push(id);
      try { localStorage.setItem(READ_KEY, JSON.stringify(a)); } catch (_) {}
    }
    function isRead(id) { return readIds().indexOf(id) >= 0; }
    function getSeen() { try { var a = JSON.parse(localStorage.getItem(LIST_KEY) || '[]'); return Array.isArray(a) ? a : []; } catch (_) { return []; } }
    function setSeen(ids) { try { localStorage.setItem(LIST_KEY, JSON.stringify(ids)); } catch (_) {} }

    function loadNotices() {
      var t = token();
      if (!t) return Promise.resolve([]);
      return fetch('/api/v1/user/notice/fetch?current=1&pageSize=50', {
        headers: { 'Accept': 'application/json', 'Authorization': t },
        credentials: 'same-origin'
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (!r.ok || (j && j.status === 'fail')) return [];
          var d = j && j.data;
          return (d && d.data) || (Array.isArray(d) ? d : []);
        });
      }).catch(function () { return []; });
    }

    function unreadCount() {
      var n = 0;
      for (var i = 0; i < notices.length; i += 1) if (!isRead(notices[i].id)) n += 1;
      return n;
    }

    function updateBadge() {
      if (!bell) return;
      var badge = bell.querySelector('.vpscs-bell-badge');
      if (!badge) return;
      var n = unreadCount();
      badge.textContent = n > 99 ? '99+' : String(n);
      badge.style.display = n > 0 ? 'block' : 'none';
    }

    function buildBell() {
      if (bell && document.body.contains(bell)) return;
      var bar = document.querySelector('#app header > div[ml-auto]');
      if (!bar) return;
      bell = document.createElement('div');
      bell.className = 'vpscs-bell-wrap';
      bell.innerHTML =
        '<button type="button" class="vpscs-bell-btn" aria-label="' + T('公告', 'Notices') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>' +
          '</svg>' +
          '<span class="vpscs-bell-badge" style="display:none">0</span>' +
        '</button>';
      bar.insertBefore(bell, bar.firstChild);
      bell.querySelector('.vpscs-bell-btn').addEventListener('click', function (event) {
        event.stopPropagation();
        togglePanel();
      });
      updateBadge();
    }

    function togglePanel() {
      if (panel && panel.style.display !== 'none') { panel.style.display = 'none'; return; }
      renderPanel();
    }

    function renderPanel() {
      if (!bell) return;
      if (!panel) {
        panel = document.createElement('div');
        panel.className = 'vpscs-bell-panel';
        bell.appendChild(panel);
        panel.addEventListener('click', function (event) { event.stopPropagation(); });
      }
      panel.style.display = 'block';
      panel.innerHTML = '';
      if (!notices.length) {
        var empty = document.createElement('div');
        empty.className = 'vpscs-bell-empty';
        empty.textContent = T('暂无公告', 'No notices');
        panel.appendChild(empty);
        return;
      }
      notices.forEach(function (n) {
        var item = document.createElement('button');
        item.type = 'button';
        item.className = 'vpscs-bell-item' + (isRead(n.id) ? '' : ' is-unread');
        if (!isRead(n.id)) {
          var dot = document.createElement('span');
          dot.className = 'vpscs-bell-dot';
          item.appendChild(dot);
        }
        item.appendChild(document.createTextNode(titleOf(n) || T('公告', 'Notice')));
        item.addEventListener('click', function () {
          if (panel) panel.style.display = 'none';
          markRead(n.id);
          updateBadge();
          openModal(titleOf(n), contentOf(n));
        });
        panel.appendChild(item);
      });
    }

    function buildModal() {
      if (modal && document.body.contains(modal)) return modal;
      modal = document.createElement('div');
      modal.className = 'vpscs-na-mask';
      modal.innerHTML =
        '<div class="vpscs-na-box" role="dialog" aria-modal="true">' +
          '<button type="button" class="vpscs-na-close" aria-label="' + T('关闭', 'Close') + '">&times;</button>' +
          '<div class="vpscs-na-head"></div>' +
          '<div class="vpscs-na-body"></div>' +
          '<div class="vpscs-na-foot">' +
            '<button type="button" class="vpscs-na-next"></button>' +
            '<button type="button" class="vpscs-na-ok"></button>' +
          '</div>' +
        '</div>';
      document.body.appendChild(modal);
      modal.addEventListener('click', function (event) { if (event.target === modal) closeModal(); });
      modal.querySelector('.vpscs-na-ok').addEventListener('click', function () {
        queue.length = 0;
        closeModal();
      });
      modal.querySelector('.vpscs-na-close').addEventListener('click', function () {
        queue.length = 0;
        closeModal();
      });
      modal.querySelector('.vpscs-na-next').addEventListener('click', function () {
        showNextInModal();
      });
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) closeModal();
      });
      return modal;
    }

    function openModal(title, content, hasNext) {
      var m = buildModal();
      m.querySelector('.vpscs-na-head').textContent = title || T('公告', 'Notice');
      m.querySelector('.vpscs-na-body').textContent = content || '';
      m.querySelector('.vpscs-na-ok').textContent = T('我知道了', 'Got it');
      var nextBtn = m.querySelector('.vpscs-na-next');
      nextBtn.textContent = T('下一条', 'Next');
      nextBtn.style.display = hasNext ? '' : 'none';
      m.classList.add('is-open');
      document.body.classList.add('vpscs-modal-open');
    }

    function closeModal() {
      if (!modal) return;
      modal.classList.remove('is-open');
      document.body.classList.remove('vpscs-modal-open');
    }

    function updateNextButton() {
      if (!modal) return;
      var btn = modal.querySelector('.vpscs-na-next');
      if (!btn) return;
      var hasMore = queue.some(function (n) { return !isRead(n.id); });
      btn.style.display = hasMore ? '' : 'none';
      btn.textContent = T('下一条', 'Next');
    }

    // 在当前弹窗内切换到下一条公告，不关闭弹窗；没有更多则关闭。
    function showNextInModal() {
      while (queue.length) {
        var n = queue.shift();
        if (isRead(n.id)) continue;
        markRead(n.id);
        updateBadge();
        openModal(titleOf(n), contentOf(n), queue.length > 0);
        return;
      }
      closeModal();
    }

    // 关闭 SPA 原生公告弹窗（带 markdown-body 的 n-modal），避免与新弹窗重复。
    function suppressNativeModal() {
      var mods = document.querySelectorAll('.n-modal');
      Array.prototype.forEach.call(mods, function (m) {
        if (!m.querySelector('.markdown-body')) return;
        var btn = m.querySelector('.n-dialog__close, .n-modal__close, [class*="modal__close"]');
        if (btn) btn.click();
        else m.style.display = 'none';
      });
    }

    function loggedIn() {
      var route = document.body.getAttribute('data-xg-route') || '';
      return !!token() && route && route !== '/login';
    }

    function onNotices(list) {
      notices = list || [];
      if (!loggedIn()) return;
      buildBell();
      updateBadge();
      var ids = notices.map(function (n) { return n.id; });
      var seen = getSeen();
      var fresh = notices.filter(function (n) { return seen.indexOf(n.id) < 0; });
      // 首次加载：未读公告进队列，在当前弹窗里用「下一条」依次看完。
      if (!popped) {
        popped = true;
        fresh.forEach(function (n) { queue.push(n); });
        setSeen(ids);
        if (queue.length) window.setTimeout(showNextInModal, 700);
      } else if (fresh.length) {
        // 运行中管理员新发公告：若弹窗已开则并入队列，否则新开弹窗。
        fresh.forEach(function (n) { queue.push(n); });
        setSeen(ids);
        if (modal && modal.classList.contains('is-open')) updateNextButton();
        else showNextInModal();
      }
    }

    function tick() {
      if (loggedIn()) {
        buildBell();
        suppressNativeModal();
      } else if (panel) {
        panel.style.display = 'none';
      }
      loadNotices().then(onNotices);
    }

    function boot() {
      tick();
      window.setInterval(tick, 2000);
      document.addEventListener('click', function () { if (panel && panel.style.display !== 'none') panel.style.display = 'none'; });
      window.addEventListener('hashchange', function () {
        if (panel) panel.style.display = 'none';
        popped = false; // 重新进入页面时允许再次检查新公告
      });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
    else boot();
  })();
</script>

<body>

  <div id="vpscs-landing">
    <header class="vl-top"><div class="vl-wrap vl-top-in">
      <a class="vl-brand" href="/"><span class="vl-mark"></span><span>{{ $title }}</span></a>
      <div class="vl-head-right">
        <button type="button" class="vl-lang" id="vl-lang" aria-label="切换语言 / Switch language">EN</button>
        <nav class="vl-actions" data-landing-auth><a class="vl-link vl-enter-app" href="#/login">登录</a><a class="vl-btn vl-enter-app" href="#/register">注册</a></nav>
      </div>
    </div></header>
    <main>
      <section class="vl-hero"><div class="vl-wrap vl-hero-in">
        <div><p class="vl-eyebrow"><span class="vl-dot"></span>稳定、安全、简单易用</p><h1 class="vl-title">{{ $title }}</h1><p class="vl-lead">让复杂的线路配置留在后台，为您提供清晰的套餐选择与便捷的全平台连接体验。</p><p class="vl-cta" data-landing-auth><a class="vl-btn vl-enter-app" href="#/register">立即注册</a><a class="vl-btn vl-btn-soft vl-enter-app" href="#/login">登录</a></p><p class="vl-platforms">支持 iPhone、安卓、Mac 与 Windows</p></div>
        <div class="vl-phone"><p class="vl-phone-top"><span class="vl-mark"></span>{{ $title }}</p><div class="vl-mini-card"><p class="vl-mini-label">我的套餐</p><p class="vl-mini-plan">高速稳定 · 多平台通用</p><p class="vl-bar"><span></span></p><p>本期流量使用情况</p><p class="vl-mini-button">复制订阅链接</p></div></div>
      </div></section>
      <section class="vl-section vl-dl-section" id="vl-download" hidden><div class="vl-wrap"><div class="vl-dl-card">
        <div class="vl-dl-head">
          <div><h2 class="vl-h2">下载客户端</h2></div>
          <span class="vl-dl-ver" id="vl-dl-ver" hidden></span>
        </div>
        <ul class="vl-dl-list" id="vl-dl-list"></ul>
      </div></div></section>
      <section class="vl-section"><div class="vl-wrap"><h2 class="vl-h2 vl-center">为速度与稳定而做</h2><p class="vl-sub vl-center">简单选择套餐，登录后即可获取订阅并开始使用。</p><ul class="vl-features">
        <li class="vl-feature"><span class="vl-feature-icon">⚡</span><h3>高速稳定</h3><p>多线路智能调度，满足日常浏览、视频与工作需求。</p></li>
        <li class="vl-feature"><span class="vl-feature-icon">⌁</span><h3>一键添加</h3><p>复制订阅链接，在客户端添加一次，后续打开即可连接。</p></li>
        <li class="vl-feature"><span class="vl-feature-icon">▣</span><h3>全平台通用</h3><p>支持手机和电脑，一个账号管理套餐、流量与设备。</p></li>
        <li class="vl-feature"><span class="vl-feature-icon">▢</span><h3>加密传输</h3><p>连接过程加密，在公共网络环境下使用更加安心。</p></li>
      </ul></div></section>
      <section class="vl-section vl-soft"><div class="vl-wrap"><h2 class="vl-h2 vl-center">三步开始使用</h2><p class="vl-sub vl-center">从注册到连接，只需要简单三步。</p><ol class="vl-steps">
        <li class="vl-step"><span class="vl-step-n">1</span><h3>注册账号</h3><p>创建账号并进入用户中心。</p></li>
        <li class="vl-step"><span class="vl-step-n">2</span><h3>选择套餐</h3><p>按时间或一次性流量，选择适合自己的套餐。</p></li>
        <li class="vl-step"><span class="vl-step-n">3</span><h3>添加到 App</h3><p>复制订阅链接并添加到客户端即可使用。</p></li>
      </ol></div></section>
      <section class="vl-section"><div class="vl-wrap vl-regions-wrap"><div><h2 id="vl-region-title" class="vl-h2">覆盖多个地区</h2><p class="vl-sub" style="margin:0">节点按地区分布，后台可以随时增加、修改或删除展示地区。</p></div><ul id="vl-region-list" class="vl-regions"></ul></div></section>
      <section class="vl-section vl-soft" id="plans"><div class="vl-wrap"><h2 class="vl-h2 vl-center">套餐与价格</h2><p class="vl-sub vl-center">以下内容实时读取后台已上架商品，修改套餐后首页自动同步。</p><div class="vl-plan-filter" role="group" aria-label="套餐类型"><button class="vl-filter-btn is-active" data-plan-filter="all">全部</button><button class="vl-filter-btn" data-plan-filter="periodic">周期性</button><button class="vl-filter-btn" data-plan-filter="onetime">一次性</button></div><ul id="vl-plan-list" class="vl-plans"><li class="vl-empty">正在加载套餐…</li></ul></div></section>
      <section class="vl-section"><div class="vl-wrap"><div class="vl-final"><h2 class="vl-h2">现在开始</h2><p>注册账号、选择套餐，几分钟即可完成配置。</p><p class="vl-cta" data-landing-auth style="justify-content:center"><a class="vl-btn vl-enter-app" href="#/register">立即注册</a><a class="vl-link vl-enter-app" style="color:#fff" href="#/login">已有账号，去登录</a></p></div></div></section>
    </main>
    <footer class="vl-foot"><div class="vl-wrap vl-foot-in"><span>© {{ $title }}</span><span class="vl-version">VPSCS v2026.11.28.1</span><span data-landing-auth><a class="vl-link vl-enter-app" href="#/login">登录</a> · <a class="vl-link vl-enter-app" href="#/register">注册</a></span></div></footer>
  </div>

  <script>
    window.routerBase = "/";
    window.settings = {
      title: '{{$title}}',
      assets_path: '/theme/{{$theme}}/assets',
      theme: {
        color: '{{ $theme_config['theme_color'] ?? "default" }}',
      },
      version: '{{$version}}',
      background_url: '{{$theme_config['background_url']}}',
      description: '{{$description}}',
      i18n: [
        'zh-CN',
        'en-US'
      ],
      logo: '{{$logo}}'
    }
  </script>
  <div id="app"></div>
  {!! $theme_config['custom_html'] !!}
  <script>
    (function () {
      var appLoaded = false;
      function loadUserApp() {
        if (appLoaded) return;
        appLoaded = true;
        var script = document.createElement('script');
        script.type = 'module';
        script.crossOrigin = 'anonymous';
        script.src = '/theme/{{$theme}}/assets/umi.js?v={{$assetVer}}';
        document.head.appendChild(script);
      }
      // 续费时要把 subscription_id 带进下单请求，否则后端会把续费判成新购。
      // 应用内部下单走 axios(XHR) + x-www-form-urlencoded，fetch 与 XHR 两条通道都要挂。
      var RENEW_URL = /\/api\/v1\/user\/order\/save(?:\?|$)/;
      var RENEW_KEY = 'vpscs_renew_subscription_id';
      function readRenew() {
        try { return JSON.parse(sessionStorage.getItem(RENEW_KEY) || 'null'); } catch (_) { return null; }
      }
      function clearRenew() { sessionStorage.removeItem(RENEW_KEY); }
      function withRenewId(body) {
        var renew = readRenew();
        if (!renew || !renew.id) return body;
        // 只有仍然停在这张订阅对应的套餐详情页时才注入，避免误绑到别的套餐。
        if (renew.plan && !new RegExp('^#/plan/' + renew.plan + '(?:[?/]|$)').test(location.hash)) {
          clearRenew();
          return body;
        }
        clearRenew();
        var text = typeof body === 'string' ? body : '';
        if (text.trim().charAt(0) === '{') {
          try {
            var payload = JSON.parse(text);
            payload.subscription_id = Number(renew.id);
            return JSON.stringify(payload);
          } catch (_) {}
        }
        return (text ? text + '&' : '') + 'subscription_id=' + encodeURIComponent(String(renew.id));
      }
      var nativeFetch = window.fetch.bind(window);
      window.fetch = function (input, init) {
        var url = typeof input === 'string' ? input : input.url;
        if (RENEW_URL.test(url) && readRenew() && init && typeof init.body === 'string') {
          init = Object.assign({}, init, { body: withRenewId(init.body) });
        }
        return nativeFetch(input, init);
      };
      var nativeOpen = XMLHttpRequest.prototype.open;
      var nativeSend = XMLHttpRequest.prototype.send;
      XMLHttpRequest.prototype.open = function (method, url) {
        this.__vpscsUrl = String(url || '');
        return nativeOpen.apply(this, arguments);
      };
      XMLHttpRequest.prototype.send = function (body) {
        if (RENEW_URL.test(this.__vpscsUrl || '') && readRenew() && typeof body === 'string') {
          body = withRenewId(body);
        }
        return nativeSend.call(this, body);
      };

      function inLanding() { return !location.hash || location.hash === '#' || location.hash === '#/'; }
      var landingRequested = inLanding();
      function syncView() {
        document.body.classList.toggle('vpscs-landing-mode', landingRequested || inLanding());
        if (landingRequested && location.hash && !inLanding()) history.replaceState(null, '', location.pathname + location.search);
      }
      syncView();
      if (!landingRequested) loadUserApp();
      addEventListener('hashchange', syncView);
      document.querySelectorAll('.vl-enter-app').forEach(function (link) { link.addEventListener('click', function () { landingRequested = false; document.body.classList.remove('vpscs-landing-mode'); loadUserApp(); }); });

      var T = window.vpscsT;
      // 着陆页静态文案的中英对照（key 是中文原文，首次翻译时记在 data-zh 上）
      var LANDING_EN = {
        '稳定、安全、简单易用': 'Stable, secure and easy to use',
        '让复杂的线路配置留在后台，为您提供清晰的套餐选择与便捷的全平台连接体验。': 'Keep the complicated line configuration in the background, with clear plan choices and a smooth cross-platform connection experience.',
        '立即注册': 'Sign up now',
        '登录': 'Sign in',
        '注册': 'Sign up',
        '进入后台': 'Open dashboard',
        '支持 iPhone、安卓、Mac 与 Windows': 'Works on iPhone, Android, Mac and Windows',
        '我的套餐': 'My plan',
        '高速稳定 · 多平台通用': 'Fast & stable · works everywhere',
        '本期流量使用情况': 'Traffic usage this cycle',
        '复制订阅链接': 'Copy subscription link',
        '为速度与稳定而做': 'Built for speed and stability',
        '简单选择套餐，登录后即可获取订阅并开始使用。': 'Pick a plan, sign in to get your subscription and start using it.',
        '高速稳定': 'Fast & stable',
        '多线路智能调度，满足日常浏览、视频与工作需求。': 'Smart multi-line routing for browsing, streaming and work.',
        '一键添加': 'One-tap setup',
        '复制订阅链接，在客户端添加一次，后续打开即可连接。': 'Add the subscription link to your client once, then just open it to connect.',
        '全平台通用': 'All platforms',
        '支持手机和电脑，一个账号管理套餐、流量与设备。': 'Phone and desktop, one account for plans, traffic and devices.',
        '加密传输': 'Encrypted transport',
        '连接过程加密，在公共网络环境下使用更加安心。': 'Encrypted connections keep you safer on public networks.',
        '三步开始使用': 'Get started in 3 steps',
        '从注册到连接，只需要简单三步。': 'From sign-up to connection in three simple steps.',
        '注册账号': 'Create an account',
        '创建账号并进入用户中心。': 'Create an account and open the user center.',
        '选择套餐': 'Choose a plan',
        '按时间或一次性流量，选择适合自己的套餐。': 'Pick a plan by duration or one-time traffic.',
        '添加到 App': 'Add to your app',
        '复制订阅链接并添加到客户端即可使用。': 'Copy the subscription link into your client and connect.',
        '覆盖多个地区': 'Multiple regions',
        '节点按地区分布，后台可以随时增加、修改或删除展示地区。': 'Nodes are grouped by region and can be updated from the admin panel at any time.',
        '套餐与价格': 'Plans & pricing',
        '以下内容实时读取后台已上架商品，修改套餐后首页自动同步。': 'Plans are loaded live from the admin panel and sync automatically after edits.',
        '全部': 'All',
        '周期性': 'Periodic',
        '一次性': 'One-time',
        '正在加载套餐…': 'Loading plans…',
        '现在开始': 'Start now',
        '注册账号、选择套餐，几分钟即可完成配置。': 'Create an account, choose a plan and you are ready in minutes.',
        '已有账号，去登录': 'Already have an account? Sign in',
        '该分类暂无在售套餐': 'No plans available in this category',
        '套餐加载失败，请稍后刷新': 'Failed to load plans, please refresh later',
        '下载客户端': 'Download the client',
        '安装客户端后复制订阅链接即可使用；后台填写了对应系统的下载地址才会显示。': 'Install the client and add your subscription link. A platform only shows up after its download link is filled in the admin panel.'
      };
      function translateLanding() {
        var en = window.vpscsIsEn();
        var toggle = document.getElementById('vl-lang');
        if (toggle) toggle.textContent = en ? '中文' : 'EN';
        // 按文本节点翻译：像 <p><span class="vl-dot"></span>文案</p> 这种带装饰子元素的段落也能正确替换。
        var root = document.getElementById('vpscs-landing');
        if (!root) return;
        // 英文 → 中文：动态生成的按钮（如「Open dashboard」）没有记录过原文，用反查表还原。
        var EN_TO_ZH = {};
        Object.keys(LANDING_EN).forEach(function (key) { EN_TO_ZH[LANDING_EN[key]] = key; });
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var node;
        while ((node = walker.nextNode())) {
          var zh = node.__vpscsZh;
          if (zh === undefined) {
            var key = (node.nodeValue || '').trim();
            if (LANDING_EN[key]) zh = node.__vpscsZh = key;
            else if (!en && EN_TO_ZH[key]) zh = node.__vpscsZh = EN_TO_ZH[key];
            else continue;
          }
          node.nodeValue = en ? LANDING_EN[zh] : zh;
        }
        document.documentElement.lang = en ? 'en' : 'zh-CN';
      }
      (function initLandingLang() {
        var toggle = document.getElementById('vl-lang');
        if (!toggle) return;
        toggle.addEventListener('click', function () {
          var next = window.vpscsIsEn() ? 'zh-CN' : 'en-US';
          try { localStorage.setItem('VUE_NAIVE_LOCALE', JSON.stringify({ value: next, time: Date.now() })); } catch (_) {}
          translateLanding();
          renderRegions();
          renderPlans();
          renderLandingDownloads();
          var subHost = document.querySelector('.vpscs-subscription-host');
          if (subHost) paintSubscriptionDownloads(subHost);
        });
        translateLanding();
      })();

      var periods = [
        ['month_price', '月', 'mo'], ['quarter_price', '季', 'qtr'], ['half_year_price', '半年', '6mo'],
        ['year_price', '年', 'yr'], ['two_year_price', '两年', '2yr'], ['three_year_price', '三年', '3yr']
      ];
      var landingPlans = [];
      var planFilter = 'all';
      var regionSource = @json($theme_config['landing_regions'] ?? '');
      var regions = String(regionSource || '').split(/\r?\n/).map(function (line) {
        var parts = line.split('|').map(function (part) { return part.trim(); });
        return { code: parts[0] || '', name: parts[1] || '', count: parts[2] || '' };
      }).filter(function (region) { return region.code && region.name; });
      function renderRegions() {
        document.getElementById('vl-region-title').textContent = T('覆盖 ', 'Covering ') + regions.length + T(' 个地区', ' regions');
        document.getElementById('vl-region-list').innerHTML = regions.map(function (region) {
          return '<li class="vl-region"><span class="vl-cc">' + escapeHtml(region.code) + '</span><span class="vl-region-name">' + escapeHtml(region.name) + '</span><span class="vl-region-count">' + escapeHtml(region.count ? region.count + T(' 个节点', ' nodes') : T('已覆盖', 'Covered')) + '</span></li>';
        }).join('');
      }
      renderRegions();

      // ---- 客户端下载：地址与版本号全部读后台「软件管理 → 版本更新」 ----
      // 只渲染后台填了地址的系统，没填就不显示，避免出现点了没反应的死按钮。
      var clientDownloads = null;
      var clientDownloadsWaiters = [];
      function buildClientPlatforms() {
        var cfg = clientDownloads || {};
        var list = [];
        if (cfg.windows_download_url) list.push({ key: 'windows', name: 'Windows', icon: '⊞', note: T('Windows 10 / 11 · x64', 'Windows 10 / 11 · x64'), url: cfg.windows_download_url });
        if (cfg.macos_download_url) list.push({ key: 'macos', name: 'macOS', icon: '⌘', note: T('Intel 与 Apple 芯片', 'Intel & Apple silicon'), url: cfg.macos_download_url });
        if (cfg.android_download_url) list.push({ key: 'android', name: 'Android', icon: '▤', note: T('Android 8.0 及以上', 'Android 8.0+'), url: cfg.android_download_url });
        return list;
      }
      function clientVersion() {
        return String((clientDownloads && clientDownloads.latest_version) || '').replace(/^v/i, '').trim();
      }
      function ensureClientDownloads(callback) {
        if (clientDownloads) { if (callback) callback(); return; }
        if (callback) clientDownloadsWaiters.push(callback);
        if (ensureClientDownloads.busy) return;
        ensureClientDownloads.busy = true;
        nativeFetch('/api/v1/guest/software/config', { credentials: 'same-origin', cache: 'no-store' }).then(function (r) { return r.json(); }).then(function (payload) {
          clientDownloads = (payload && payload.data) || {};
        }).catch(function () { clientDownloads = {}; }).finally(function () {
          ensureClientDownloads.busy = false;
          var waiters = clientDownloadsWaiters.slice();
          clientDownloadsWaiters = [];
          waiters.forEach(function (fn) { try { fn(); } catch (_) {} });
        });
      }
      function renderLandingDownloads() {
        var section = document.getElementById('vl-download');
        var list = document.getElementById('vl-dl-list');
        var badge = document.getElementById('vl-dl-ver');
        if (!section || !list) return;
        var items = buildClientPlatforms();
        if (!items.length) { section.hidden = true; list.innerHTML = ''; return; }
        section.hidden = false;
        var version = clientVersion();
        if (badge) { badge.hidden = !version; badge.textContent = version ? T('最新版本 v', 'Latest v') + version : ''; }
        list.innerHTML = items.map(function (item) {
          return '<li class="vl-dl-item"><span class="vl-dl-ico">' + item.icon + '</span>'
            + '<div class="vl-dl-meta"><span class="vl-dl-name">' + escapeHtml(item.name) + '</span><span class="vl-dl-note">' + escapeHtml(item.note) + '</span></div>'
            + '<a class="vl-dl-btn" href="' + escapeHtml(item.url) + '" target="_blank" rel="noopener">' + T('下载', 'Download') + '</a></li>';
        }).join('');
      }
      ensureClientDownloads(renderLandingDownloads);

      // 商品卡的唯一模板：着陆页与用户中心共用同一份，字段/排版不会再分叉。
      function planBenefits(content) {
        var raw = String(content == null ? '' : content);
        var parsed = null;
        try { parsed = JSON.parse(raw); } catch (_) {}
        if (Array.isArray(parsed)) {
          return parsed.slice(0, 6).map(function (item) {
            var ok = item && item.support !== false;
            return '<li class="' + (ok ? '' : 'is-off') + '">' + (ok ? '✓ ' : '✗ ') + escapeHtml((item && item.feature) || '') + '</li>';
          }).join('');
        }
        var text = raw.replace(/<br\s*\/?>/gi, '\n').replace(/<\/(p|div|li|h[1-6])>/gi, '\n').replace(/<[^>]+>/g, '');
        return text.split(/\r?\n/).map(function (line) { return line.trim(); }).filter(Boolean).slice(0, 6)
          .map(function (line) { return '<li>✓ ' + escapeHtml(line) + '</li>'; }).join('');
      }

      function planCardHtml(plan, action) {
        var hasPeriodic = periods.some(function (p) { return Number(plan[p[0]] || 0) > 0; });
        var one = !hasPeriodic && Number(plan.onetime_price || 0) > 0;
        var selected = one ? ['onetime_price', '一次性', 'one-time'] : periods.find(function (p) { return Number(plan[p[0]] || 0) > 0; });
        if (!selected) selected = ['onetime_price', '一次性', 'one-time'];
        var price = Number(plan[selected[0]] || 0) / 100;
        var suffix = one ? '' : ' / ' + T(selected[1], selected[2]);
        var notes = [];
        if (!one) {
          periods.forEach(function (p) {
            if (p[0] !== selected[0] && Number(plan[p[0]] || 0) > 0) {
              notes.push(T(p[1] + '付', p[2]) + ' ¥' + (Number(plan[p[0]]) / 100).toFixed(2));
            }
          });
        }
        // 后台「流量包/重置包」价格也要出现在卡片上，价格才和套餐管理一致。
        if (Number(plan.reset_price || 0) > 0) notes.push(T('流量包', 'Data pack') + ' ¥' + (Number(plan.reset_price) / 100).toFixed(2));
        var extra = notes.slice(0, 3).join(' · ') || (one ? T('一次购买，长期有效', 'One-time purchase, no expiry') : '');
        return '<li class="vl-plan" data-plan-id="' + escapeHtml(String(plan.id || '')) + '">'
          + '<span class="vl-kind">' + T(one ? '一次性套餐' : '周期套餐', one ? 'One-time plan' : 'Periodic plan') + '</span>'
          + '<h3>' + escapeHtml(plan.name || '') + '</h3>'
          + '<p class="vl-price">¥' + price.toFixed(2) + suffix + '</p>'
          + '<ul class="vl-plan-benefits">' + planBenefits(plan.content) + '</ul>'
          + '<p class="vl-price-note">' + escapeHtml(extra) + '</p>'
          + action + '</li>';
      }

      function filterPlans(plans, mode) {
        return plans.filter(function (plan) {
          var one = plan.onetime_price != null && Number(plan.onetime_price) > 0;
          return mode === 'all' || (mode === 'onetime' ? one : !one);
        });
      }

      function renderPlans() {
        var list = document.getElementById('vl-plan-list');
        var plans = filterPlans(landingPlans, planFilter);
        if (!plans.length) { list.innerHTML = '<li class="vl-empty">' + T('该分类暂无在售套餐', 'No plans available in this category') + '</li>'; return; }
        list.innerHTML = plans.map(function (plan) {
          return planCardHtml(plan, '<a class="vl-btn" href="#/register">' + T('订阅', 'Subscribe') + '</a>');
        }).join('');
      }
      // 卡片是异步渲染的，点击必须委托，否则按钮拿到的是没绑事件的死链。
      document.getElementById('vl-plan-list').addEventListener('click', function (event) {
        var link = event.target.closest('a.vl-btn');
        if (!link) return;
        event.preventDefault();
        landingRequested = false;
        document.body.classList.remove('vpscs-landing-mode');
        loadUserApp();
        location.hash = storedAccessToken() ? '#/plan' : '#/register';
      });
      document.querySelectorAll('.vl-filter-btn').forEach(function (button) { button.addEventListener('click', function () { planFilter = button.dataset.planFilter; document.querySelectorAll('.vl-filter-btn').forEach(function (item) { item.classList.toggle('is-active', item === button); }); renderPlans(); }); });
      fetch('/api/v1/guest/plan/fetch').then(function (r) { return r.json(); }).then(function (payload) {
        landingPlans = payload.data || [];
        renderPlans();
      }).catch(function () { document.getElementById('vl-plan-list').innerHTML = '<li class="vl-empty">' + T('套餐加载失败，请稍后刷新', 'Failed to load plans, please refresh later') + '</li>'; });

      function escapeHtml(value) { var div = document.createElement('div'); div.textContent = value; return div.innerHTML; }

      // Xboard 的 storage 封装 getKey() 会 toUpperCase()，实际 key 是全大写的
      // VUE_NAIVE_ACCESS_TOKEN，值形如 {"value":"<token>","time":...,"expire":...}。
      // 按驼峰 key 去读永远是 null，请求就不带 Authorization，接口一律 403。
      function storedAccessToken() {
        var raw = '';
        try {
          for (var i = 0; i < localStorage.length; i += 1) {
            var key = localStorage.key(i) || '';
            if (key.toUpperCase() === 'VUE_NAIVE_ACCESS_TOKEN') { raw = localStorage.getItem(key) || ''; break; }
          }
        } catch (_) {}
        if (!raw) raw = localStorage.getItem('access_token') || localStorage.getItem('Vue_Naive_access_token') || '';
        var token = raw;
        try {
          var saved = JSON.parse(raw);
          if (saved && typeof saved === 'object') {
            if (saved.expire && Number(saved.expire) <= Date.now()) return '';
            token = typeof saved.value === 'string' ? saved.value : '';
          }
        } catch (_) {}
        return typeof token === 'string' ? token : '';
      }
      function authHeaders() {
        var token = storedAccessToken();
        return token ? { Authorization: token } : {};
      }
      function enterApp(event) {
        if (event) event.preventDefault();
        landingRequested = false;
        document.body.classList.remove('vpscs-landing-mode');
        loadUserApp();
        location.hash = '#/dashboard';
      }
      function syncLandingAuth() {
        if (!storedAccessToken()) return;
        document.querySelectorAll('[data-landing-auth]').forEach(function (node) {
          node.innerHTML = '<a class="vl-btn vl-dashboard-link" href="#/dashboard">' + T('进入后台', 'Open dashboard') + '</a>';
          node.querySelector('.vl-dashboard-link').addEventListener('click', enterApp);
        });
      }
      syncLandingAuth();

      // The app's own labels get a light touch-up (detail / close actions), while
      // the plan shelf is re-painted on every relevant DOM change.
      new MutationObserver(function () {
        document.querySelectorAll('label,button,span').forEach(function (node) {
          var label = node.childElementCount === 0 ? node.textContent.trim() : '';
          var action = node.closest('button,a');
          if (action && ['查看', '查看详情'].includes(label)) action.classList.add('vpscs-action-view');
          if (action && ['关闭', '取消'].includes(label)) action.classList.add('vpscs-action-danger');
        });
        syncPlanShelf();
        enhancePlanPeriod();
        renderSubscriptionList();
        pruneShortcutRows();
      }).observe(document.getElementById('app'), { childList: true, subtree: true });

      // 用户中心「购买订阅」：隐藏应用原生卡片，用与着陆页完全相同的模板重绘。
      var shelfPlans = null;
      var shelfLoading = false;
      var shelfFilter = 'all';

      function planShelfMode() { return /^#\/plan\/?$/.test(location.hash); }
      function planDetailMode() { return /^#\/plan\/\d+/.test(location.hash); }

      // 隐藏应用自带的标题与筛选器：版式改由与着陆页一致的区块接管。
      function tagPlanChrome() {
        if (!planShelfMode()) return;
        Array.prototype.slice.call(document.querySelectorAll('#app h2')).forEach(function (heading) {
          if (heading.classList.contains('vl-h2') || heading.closest('.vpscs-shelf')) return;
          if (/^(选择最适合|Choose the right plan)/.test(heading.textContent.replace(/\s+/g, ''))) heading.classList.add('vpscs-native-heading');
        });
        // 原生筛选是 Naive UI 的 radio 组（全部 / 按周期 / 按流量），按标签定位后整组隐藏。
        Array.prototype.slice.call(document.querySelectorAll('#app label, #app .n-radio__label')).forEach(function (label) {
          var text = label.textContent.replace(/\s+/g, '');
          if (!/^(按周期|按流量|By Cycle|Pay As You Go)$/.test(text)) return;
          var group = label.closest('.n-radio-group') || label.closest('[role="radiogroup"]');
          if (group) group.classList.add('vpscs-native-filter');
        });
      }

      // The app re-renders its own grid on every filter/sort change, so the
      // native shelf is hidden with an inline !important style: relying on a
      // single class rule was not enough after a client-side route change.
      function hideNativePlanGrid() {
        // Vue may teleport the plan page outside #app, so do not scope this to
        // one root: every native plan grid on the page is ours to replace.
        Array.prototype.slice.call(document.querySelectorAll('.card-container')).forEach(function (grid) {
          grid.setAttribute('data-vpscs-native-grid', '1');
          grid.style.setProperty('display', 'none', 'important');
        });
      }

      function restoreNativePlanGrid() {
        Array.prototype.slice.call(document.querySelectorAll('[data-vpscs-native-grid]')).forEach(function (grid) {
          grid.style.removeProperty('display');
          grid.removeAttribute('data-vpscs-native-grid');
        });
      }

      function shelfHeadHtml() {
        var options = [['all', T('全部', 'All')], ['periodic', T('周期性', 'Periodic')], ['onetime', T('一次性', 'One-time')]];
        return '<div class="vpscs-shelf-head">'
          + '<h2 class="vl-h2">' + T('选择最适合您的计划', 'Choose the plan that fits you') + '</h2>'
          + '<p class="vl-sub">' + T('所有套餐与后台商品实时同步，周期套餐与一次性流量包分开选择。', 'Plans sync live with the admin panel; periodic plans and one-time traffic packs are listed separately.') + '</p>'
          + '<div class="vl-plan-filter" role="group" aria-label="' + T('套餐类型', 'Plan type') + '">'
          + options.map(function (option) {
            return '<button type="button" class="vl-filter-btn' + (shelfFilter === option[0] ? ' is-active' : '') + '" data-shelf-filter="' + option[0] + '">' + option[1] + '</button>';
          }).join('')
          + '</div></div>';
      }

      function shelfSectionHtml(kind, plans) {
        if (!plans.length) return '';
        var label = kind === 'onetime' ? T('一次性流量套餐', 'One-time traffic plans') : T('周期套餐', 'Periodic plans');
        return '<section class="vpscs-shelf-group" data-kind="' + kind + '">'
          + '<h3 class="vpscs-shelf-group-title">' + label + '<span>' + plans.length + T(' 个在售', ' available') + '</span></h3>'
          + '<ul class="vl-plans">' + plans.map(function (plan) {
            return planCardHtml(plan, '<button type="button" class="vl-btn" data-buy="' + escapeHtml(String(plan.id || '')) + '">' + T('立即订阅', 'Subscribe') + '</button>');
          }).join('') + '</ul></section>';
      }

      function paintPlanShelf() {
        var shelf = document.getElementById('vpscs-plan-shelf');
        if (!shelf || !shelfPlans) return;
        var key = shelfFilter + '|' + JSON.stringify(shelfPlans);
        // 指纹记在元素自身的 dataset 上：Vue 切走再切回来时会把架子节点销毁重建，
        // 若用闭包变量记指纹，新节点会被误判为「已画过」导致商品不显示（必须刷新页面）。
        if (key === shelf.dataset.vpscsPainted) return;
        shelf.dataset.vpscsPainted = key;
        var periodic = shelfFilter === 'onetime' ? [] : filterPlans(shelfPlans, 'periodic');
        var onetime = shelfFilter === 'periodic' ? [] : filterPlans(shelfPlans, 'onetime');
        var html = shelfHeadHtml() + shelfSectionHtml('periodic', periodic) + shelfSectionHtml('onetime', onetime);
        if (!periodic.length && !onetime.length) html += '<p class="vl-empty">' + T('该分类暂无在售套餐', 'No plans available in this category') + '</p>';
        shelf.innerHTML = html;
        hideNativePlanGrid();
        tagPlanChrome();
      }

      function fetchShelfPlans(shelf) {
        if (shelfLoading) return;
        shelfLoading = true;
        shelf.innerHTML = shelfHeadHtml() + '<p class="vl-empty">' + T('正在加载套餐…', 'Loading plans…') + '</p>';
        nativeFetch('/api/v1/user/plan/fetch', { headers: authHeaders(), credentials: 'same-origin', cache: 'no-store' })
          .then(function (r) { if (!r.ok) throw new Error(r.status === 403 ? T('登录已过期，请重新登录', 'Session expired, please sign in again') : T('套餐加载失败（' + r.status + '）', 'Failed to load plans (' + r.status + ')')); return r.json(); })
          .then(function (payload) { shelfPlans = payload.data || []; var painted = document.getElementById('vpscs-plan-shelf'); if (painted) painted.dataset.vpscsPainted = ''; paintPlanShelf(); })
          .catch(function (error) { shelf.innerHTML = shelfHeadHtml() + '<p class="vl-empty">' + escapeHtml(error.message || T('套餐加载失败', 'Failed to load plans')) + '</p>'; })
          .finally(function () { shelfLoading = false; });
      }

      function mountPlanShelf() {
        if (!planShelfMode()) return;
        var shelf = document.getElementById('vpscs-plan-shelf');
        if (!shelf) {
          var grids = Array.prototype.slice.call(document.querySelectorAll('.card-container'));
          var grid = grids.filter(function (item) { return item.getClientRects().length > 0; })[0] || grids[0];
          if (!grid) return;
          shelf = document.createElement('div');
          shelf.id = 'vpscs-plan-shelf';
          shelf.className = 'vpscs-shelf';
          grid.parentNode.insertBefore(shelf, grid.nextSibling);
        }
        // Keep both guards: the class for CSS, the inline style for safety.
        document.body.classList.add('vpscs-shelf-mode');
        hideNativePlanGrid();
        tagPlanChrome();
        if (shelfPlans) { paintPlanShelf(); return; }
        fetchShelfPlans(shelf);
      }

      function syncPlanShelf() {
        var onPlan = planShelfMode();
        document.body.classList.toggle('vpscs-plan-page', onPlan);
        if (!onPlan) {
          var stale = document.getElementById('vpscs-plan-shelf');
          if (stale) {
            stale.remove();
            // Force a re-fetch next time: an administrator may have edited a
            // product in the meantime, and the card must follow that change.
            shelfPlans = null;
            shelfLoading = false;
          } else {
            // Vue 切路由时会把架子节点一起销毁：这种情况拿不到节点，
            // 但 shelfPlans 缓存保留即可，重新进入时新节点没有绘制指纹会自动重画。
          }
          document.body.classList.remove('vpscs-shelf-mode');
          restoreNativePlanGrid();
          return;
        }
        mountPlanShelf();
      }

      document.addEventListener('click', function (event) {
        if (!planShelfMode()) return;
        var filter = event.target.closest('#vpscs-plan-shelf [data-shelf-filter]');
        if (filter) {
          event.preventDefault();
          shelfFilter = filter.getAttribute('data-shelf-filter');
          var paintedShelf = document.getElementById('vpscs-plan-shelf');
          if (paintedShelf) paintedShelf.dataset.vpscsPainted = '';
          paintPlanShelf();
          return;
        }
        var buy = event.target.closest('#vpscs-plan-shelf [data-buy]');
        var card = event.target.closest('#vpscs-plan-shelf .vl-plan');
        if (buy) { event.preventDefault(); location.hash = '#/plan/' + buy.getAttribute('data-buy'); return; }
        if (card) { location.hash = '#/plan/' + (card.getAttribute('data-plan-id') || ''); return; }
      }, true);
      addEventListener('hashchange', function () { setTimeout(syncPlanShelf, 0); });
      // Vue re-creates the native grid when the segmented filter changes; hide
      // it immediately instead of waiting for the 900ms safety tick.
      (function () {
        if (!window.MutationObserver) return;
        var queued = false;
        new MutationObserver(function () {
          if (queued) return;
          queued = true;
          setTimeout(function () {
            queued = false;
            if (!planShelfMode()) return;
            if (document.getElementById('vpscs-plan-shelf')) { hideNativePlanGrid(); tagPlanChrome(); }
          }, 0);
        }).observe(document.body, { childList: true, subtree: true });
      })();

      // 套餐详情：把「付款周期」提到两栏布局上方，整行横向排列，用对号表示已选中。
      function enhancePlanPeriod() {
        if (!planDetailMode()) {
          document.body.classList.remove('vpscs-period-moved');
          return;
        }
        var cards = Array.prototype.slice.call(document.querySelectorAll('#app .n-card'));
        var periodCard = null;
        cards.forEach(function (card) {
          var header = card.querySelector('.n-card-header__main, .n-card-header');
          if (header && /^(付款周期|Payment Cycle)$/.test(header.textContent.replace(/\s+/g, ''))) periodCard = card;
        });
        if (!periodCard) return;
        if (!periodCard.classList.contains('vpscs-period-top')) {
          var leftColumn = periodCard.parentElement;
          var layout = leftColumn && leftColumn.parentElement;
          // 只在「左侧套餐信息 + 右侧订单栏」的两栏布局里上移，避免搬乱别的页面。
          if (layout && /grid-cols-/.test(String(layout.className || ''))) {
            layout.parentNode.insertBefore(periodCard, layout);
            periodCard.classList.add('vpscs-period-top');
            document.body.classList.add('vpscs-period-moved');
          }
        }
        // Rows are re-rendered on every period change, so tag them each pass.
        Array.prototype.slice.call(periodCard.querySelectorAll('.n-card__content > div')).forEach(function (wrapper) {
          var row = wrapper.firstElementChild || wrapper;
          row.classList.add('vpscs-period-row');
        });
      }

      var subscriptionRenderBusy = false;
      var subscriptionItems = [];
      var subscriptionHost = null;

      // 订阅类型：一次性套餐没有到期时间（后端 buyByOneTime 会把 expired_at 置空），
      // 周期套餐一定有到期时间；老数据兜底再看一眼套餐价格配置。
      function subscriptionKind(item) {
        var expiredAt = item.expired_at;
        if (!(expiredAt === null || expiredAt === undefined || Number(expiredAt) === 0)) {
          return { key: 'period', label: T('周期套餐', 'Periodic') };
        }
        var prices = (item.plan && item.plan.prices) || {};
        var periodKeys = ['monthly', 'quarterly', 'half_yearly', 'yearly', 'two_yearly', 'three_yearly',
          'month_price', 'quarter_price', 'half_year_price', 'year_price', 'two_year_price', 'three_year_price'];
        var hasPeriod = periodKeys.some(function (key) { return Number(prices[key] || 0) > 0; });
        var hasOneTime = Number(prices.onetime || prices.onetime_price || 0) > 0;
        if (hasPeriod && !hasOneTime) return { key: 'period', label: T('周期套餐', 'Periodic') };
        return { key: 'onetime', label: T('一次性套餐', 'One-time') };
      }

      // 「我的订阅」卡片下方的客户端下载：只显示后台填了下载地址的系统。
      function paintSubscriptionDownloads(host) {
        if (!host) return;
        var existing = host.querySelector('.vpscs-download-block');
        var items = buildClientPlatforms();
        if (!items.length) {
          if (existing) existing.remove();
          // 配置还没拿到时再拉一次；拿到空配置后就不再重试，避免无限循环。
          if (!clientDownloads) ensureClientDownloads(function () { if (host.isConnected) paintSubscriptionDownloads(host); });
          return;
        }
        var version = clientVersion();
        var block = existing || document.createElement('div');
        block.className = 'vpscs-download-block';
        block.innerHTML = '<div class="vpscs-download-head"><span>' + T('客户端下载', 'Client download')
          + (version ? '<em>v' + escapeHtml(version) + '</em>' : '') + '</span>'
          + '<small>' + T('安装客户端后复制上方订阅链接即可连接', 'Install the client and paste the subscription link above') + '</small></div>'
          + '<div class="vpscs-download-actions">' + items.map(function (item) {
            return '<a class="vpscs-download-btn is-' + item.key + '" href="' + escapeHtml(item.url) + '" target="_blank" rel="noopener">'
              + '<span class="vpscs-download-ico">' + item.icon + '</span>'
              + '<span><b>' + escapeHtml(item.name) + '</b><small>' + escapeHtml(item.note) + '</small></span>'
              + '<span class="vpscs-download-cta">' + T('下载', 'Download') + '</span></a>';
          }).join('') + '</div>';
        if (!existing) host.appendChild(block);
      }

      function paintSubscriptionList(content, items) {
        subscriptionHost = content;
        content.classList.add('vpscs-subscription-host');
        if (!items.length) {
          var blank = document.createElement('div');
          blank.className = 'vpscs-subscription-loading is-empty';
          blank.innerHTML = '<span>' + T('当前没有有效订阅', 'No active subscription') + '</span><button type="button">' + T('购买订阅', 'Buy a plan') + '</button>';
          blank.querySelector('button').addEventListener('click', function () { clearRenew(); location.hash = '#/plan'; });
          content.replaceChildren(blank);
          paintSubscriptionDownloads(content);
          return;
        }
        var list = document.createElement('div'); list.id = 'vpscs-subscription-list'; list.className = 'vpscs-subscription-list';
        list.innerHTML = items.map(function (item, index) {
          var used = Number(item.u || 0) + Number(item.d || 0);
          var total = Number(item.transfer_enable || 0);
          var expires = item.expired_at ? new Date(Number(item.expired_at) * 1000).toLocaleDateString(window.vpscsIsEn() ? 'en-US' : 'zh-CN') : T('长期有效', 'No expiry');
          var kind = subscriptionKind(item);
          // 备注号：后端按 id 升序算好的 seq，和后台用户管理里的「订阅N」一致，
          // 名字相同的订阅也能一眼分清是哪一条。
          var no = Number(item.seq);
          if (!isFinite(no) || no <= 0) no = index + 1;
          return '<section class="vpscs-subscription-card">'
            + '<div class="vpscs-subscription-head"><span class="vpscs-subscription-no">' + T('订阅', 'Sub ') + no + '</span>'
            + '<span class="vpscs-subscription-name">' + escapeHtml(item.name || T('订阅', 'Subscription')) + '</span>'
            + '<span class="vpscs-subscription-tag is-' + kind.key + '">' + kind.label + '</span></div>'
            + '<p class="vpscs-subscription-meta">' + T('到期：', 'Expires: ') + expires + T(' · 已用 ', ' · Used ') + (used / 1073741824).toFixed(2) + ' GB / ' + (total / 1073741824).toFixed(2) + ' GB</p>'
            + '<div class="vpscs-subscription-url">' + escapeHtml(item.subscribe_url) + '</div>'
            + '<div class="vpscs-subscription-actions"><button type="button" data-renew="' + index + '">' + T('续费订阅', 'Renew') + '</button><button type="button" data-copy="' + index + '">' + T('复制订阅', 'Subscription options') + '</button></div>'
            + '</section>';
        }).join('');
        content.replaceChildren(list);
        paintSubscriptionDownloads(content);
        list.addEventListener('click', function (event) {
          var renew = event.target.closest('[data-renew]');
          var copy = event.target.closest('[data-copy]');
          if (renew) {
            var item = items[Number(renew.getAttribute('data-renew'))] || {};
            var planId = item.plan && item.plan.id ? item.plan.id : '';
            sessionStorage.setItem(RENEW_KEY, JSON.stringify({ id: Number(item.id || 0), plan: planId ? Number(planId) : 0 }));
            location.hash = planId ? '#/plan/' + planId : '#/plan';
          }
          if (copy) {
            var target = items[Number(copy.getAttribute('data-copy'))] || {};
            var targetNo = Number(target.seq);
            if (!isFinite(targetNo) || targetNo <= 0) targetNo = Number(copy.getAttribute('data-copy')) + 1;
            openCopyDialog(target.subscribe_url || '', T('订阅', 'Sub ') + targetNo + ' · ' + (target.name || T('我的订阅', 'My Subscription')));
          }
        });
      }

      function renderSubscriptionList() {
        if (!/dashboard/i.test(location.hash) || subscriptionRenderBusy) return;
        var card = Array.from(document.querySelectorAll('#app .n-card')).find(function (node) { return /我的订阅|My Subscription/.test(node.textContent || ''); });
        var content = card && card.querySelector('.n-card__content');
        if (!content) return;
        // 记住挂载的节点本身：Vue 换页时会重建这个容器，之前用 dataset 标记会导致
        // 标记留下来、内容却没了，于是「我的订阅」一直空白，必须刷新才出现。
        var painted = content.querySelector('.vpscs-subscription-list, .vpscs-subscription-loading');
        if (subscriptionHost === content && painted) return;
        if (subscriptionItems.length) {
          // 有缓存直接画，避免每次进页面都先闪一下加载态。
          paintSubscriptionList(content, subscriptionItems);
        } else {
          var loading = document.createElement('div');
          loading.className = 'vpscs-subscription-loading';
          loading.textContent = T('正在加载订阅卡片…', 'Loading subscriptions…');
          content.replaceChildren(loading);
        }
        content.classList.add('vpscs-subscription-host');
        subscriptionRenderBusy = true;
        // cache:no-store：管理员改了价格/名称后刷新即可看到。
        nativeFetch('/api/v1/user/getSubscriptions', { headers: authHeaders(), credentials: 'same-origin', cache: 'no-store' }).then(function (r) {
          if (!r.ok) throw new Error(r.status === 403 ? T('登录已过期，请重新登录', 'Session expired, please sign in again') : T('订阅接口请求失败（' + r.status + '）', 'Failed to load subscriptions (' + r.status + ')'));
          return r.json();
        }).then(function (payload) {
          if (payload.code !== 0 && payload.code !== 200 && !Array.isArray(payload.data)) throw new Error(payload.message || T('订阅加载失败', 'Failed to load subscriptions'));
          var nowSec = Math.floor(Date.now() / 1000);
          // 过期订阅直接不展示：卡片随到期自动消失，不保留历史订阅。
          var items = (Array.isArray(payload.data) ? payload.data : []).filter(function (item) {
            var expiredAt = item.expired_at;
            if (expiredAt === null || expiredAt === undefined || Number(expiredAt) === 0) return true;
            return Number(expiredAt) > nowSec;
          });
          subscriptionItems = items;
          paintSubscriptionList(content, items);
        }).catch(function (error) {
          if (subscriptionItems.length) return;
          var failed = document.createElement('div');
          failed.className = 'vpscs-subscription-loading is-error';
          failed.innerHTML = '<span>' + escapeHtml(error.message || T('订阅加载失败', 'Failed to load subscriptions')) + '</span><button type="button">' + T('重新加载', 'Retry') + '</button>';
          failed.querySelector('button').addEventListener('click', function () {
            subscriptionHost = null;
            subscriptionItems = [];
            content.replaceChildren();
            renderSubscriptionList();
          });
          content.replaceChildren(failed);
        }).finally(function () { subscriptionRenderBusy = false; });
      }

      // 订阅操作弹窗：对齐原「一键订阅」弹窗的四项入口（扫码 / 复制 / 导入 Clash / 导入 Hiddify）+ 使用教程。
      var copyDialog = null;
      var copyTarget = { url: '', name: '' };
      var ICON_QR = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14h1M14 20h1M18 18h3v3h-3z"/></svg>';
      var ICON_COPY = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="8" y="3" width="12" height="15" rx="2.5"/><path d="M16 21H6.5A2.5 2.5 0 0 1 4 18.5V8"/></svg>';
      var ICON_CLASH = '<span class="vpscs-client-icon is-clash"></span>';
      var ICON_HIDDIFY = '<span class="vpscs-client-icon is-hiddify"></span>';

      // Karing needs Clash Meta output: the legacy Clash format filters VLESS nodes.
      function karingSubscriptionUrl(url) {
        try {
          var parsed = new URL(url, window.location.origin);
          parsed.searchParams.set('flag', 'karing');
          return parsed.toString();
        } catch (_) { return url; }
      }

      function closeCopyDialog() {
        if (!copyDialog) return;
        copyDialog.classList.remove('is-open');
        document.body.classList.remove('vpscs-modal-open');
      }
      function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
          return navigator.clipboard.writeText(text).then(function () { return true; }).catch(function () { return legacyCopy(text); });
        }
        return Promise.resolve(legacyCopy(text));
      }
      function legacyCopy(text) {
        var area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.top = '-1000px';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (_) {}
        document.body.removeChild(area);
        return ok;
      }
      function ensureQrLib(done) {
        if (window.qrcode) { done(null); return; }
        var script = document.createElement('script');
        script.src = '/theme/{{$theme}}/assets/qrcode.js?v={{$assetVer}}';
        script.onload = function () { done(window.qrcode ? null : new Error(T('二维码组件加载失败', 'Failed to load the QR code component'))); };
        script.onerror = function () { done(new Error(T('二维码组件加载失败', 'Failed to load the QR code component'))); };
        document.head.appendChild(script);
      }
      function renderCopyMenu() {
        var body = copyDialog.querySelector('.vpscs-copy-body');
        body.className = 'vpscs-copy-body';
        body.innerHTML = '<div class="vpscs-copy-list">'
          + '<button type="button" class="vpscs-copy-item" data-act="qr"><span class="vpscs-copy-ico">' + ICON_QR + '</span><span class="vpscs-copy-label">' + T('扫描二维码订阅', 'Scan QR code to subscribe') + '</span></button>'
          + '<button type="button" class="vpscs-copy-item" data-act="copy"><span class="vpscs-copy-ico">' + ICON_COPY + '</span><span class="vpscs-copy-label">' + T('复制订阅地址', 'Copy subscription URL') + '</span></button>'
          + '<button type="button" class="vpscs-copy-item" data-act="karing"><span class="vpscs-copy-ico">' + ICON_COPY + '</span><span class="vpscs-copy-label">' + T('复制 Karing 订阅（含 VLESS）', 'Copy Karing subscription (VLESS)') + '</span></button>'
          + '<button type="button" class="vpscs-copy-item" data-act="clash"><span class="vpscs-copy-ico">' + ICON_CLASH + '</span><span class="vpscs-copy-label">' + T('导入到 Clash', 'Import to Clash') + '</span></button>'
          + '<button type="button" class="vpscs-copy-item" data-act="hiddify"><span class="vpscs-copy-ico">' + ICON_HIDDIFY + '</span><span class="vpscs-copy-label">' + T('导入到 Hiddify', 'Import to Hiddify') + '</span></button>'
          + '</div>';
      }
      function renderCopyQr() {
        var body = copyDialog.querySelector('.vpscs-copy-body');
        body.innerHTML = '<div class="vpscs-copy-qr"><div class="vpscs-copy-qr-box">' + T('正在生成二维码…', 'Generating QR code…') + '</div>'
          + '<p class="vpscs-copy-qr-tip">' + T('使用支持扫码的客户端进行订阅', 'Scan this code with a client that supports subscriptions') + '</p>'
          + '<button type="button" class="vpscs-copy-back">' + T('返回', 'Back') + '</button></div>';
        var box = body.querySelector('.vpscs-copy-qr-box');
        ensureQrLib(function (error) {
          if (error) { box.textContent = error.message; return; }
          try {
            var qr = window.qrcode(0, 'M');
            qr.addData(copyTarget.url);
            qr.make();
            box.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true });
          } catch (_) { box.textContent = T('二维码生成失败，请改用「复制订阅地址」', 'Failed to generate the QR code, please use "Copy subscription URL" instead'); }
        });
      }
      function openCopyDialog(url, title) {
        copyTarget.url = url || '';
        copyTarget.name = title || '';
        if (!copyDialog) {
          copyDialog = document.createElement('div');
          copyDialog.className = 'vpscs-copy-modal';
          copyDialog.innerHTML = '<div class="vpscs-copy-backdrop" data-close></div>'
            + '<div class="vpscs-copy-panel" role="dialog" aria-modal="true" aria-label="' + T('订阅操作', 'Subscription options') + '">'
            + '<div class="vpscs-copy-head"><span class="vpscs-copy-title"></span><button type="button" class="vpscs-copy-close" data-close aria-label="' + T('关闭', 'Close') + '">×</button></div>'
            + '<div class="vpscs-copy-body"></div>'
            + '<button type="button" class="vpscs-copy-tutorial">' + T('不会使用，查看使用教程', 'Need help? View the setup guide') + '</button>'
            + '</div>';
          document.body.appendChild(copyDialog);
          copyDialog.addEventListener('click', function (event) {
            if (event.target.closest('[data-close]')) { closeCopyDialog(); return; }
            if (event.target.closest('.vpscs-copy-back')) { renderCopyMenu(); return; }
            var item = event.target.closest('.vpscs-copy-item');
            if (item) { runCopyAction(item); return; }
            if (event.target.closest('.vpscs-copy-tutorial')) {
              closeCopyDialog();
              landingRequested = false;
              document.body.classList.remove('vpscs-landing-mode');
              loadUserApp();
              location.hash = '#/knowledge';
            }
          });
          addEventListener('keydown', function (event) { if (event.key === 'Escape') closeCopyDialog(); });
        }
        copyDialog.querySelector('.vpscs-copy-title').textContent = copyTarget.name ? copyTarget.name + ' · ' + T('订阅操作', 'Subscription options') : T('订阅操作', 'Subscription options');
        renderCopyMenu();
        copyDialog.classList.add('is-open');
        document.body.classList.add('vpscs-modal-open');
      }
      function runCopyAction(item) {
        var act = item.getAttribute('data-act');
        var label = item.querySelector('.vpscs-copy-label');
        if (act === 'qr') { renderCopyQr(); return; }
        if (act === 'copy' || act === 'karing') {
          var address = act === 'karing' ? karingSubscriptionUrl(copyTarget.url) : copyTarget.url;
          var originalLabel = act === 'karing'
            ? T('复制 Karing 订阅（含 VLESS）', 'Copy Karing subscription (VLESS)')
            : T('复制订阅地址', 'Copy subscription URL');
          copyText(address).then(function (ok) {
            if (ok) {
              label.textContent = T('已复制订阅地址 ✓', 'Copied ✓');
              item.classList.add('is-ok');
              setTimeout(function () { label.textContent = originalLabel; item.classList.remove('is-ok'); }, 2000);
            } else {
              label.textContent = T('复制失败，请长按弹窗内地址', 'Copy failed, long-press the URL below');
              var body = copyDialog.querySelector('.vpscs-copy-body');
              if (!body.querySelector('.vpscs-copy-fallback')) {
                var fallback = document.createElement('textarea');
                fallback.className = 'vpscs-copy-fallback';
                fallback.readOnly = true;
                fallback.rows = 3;
                fallback.value = address;
                body.appendChild(fallback);
              }
              var field = body.querySelector('.vpscs-copy-fallback');
              field.focus();
              field.select();
            }
          });
          return;
        }
        var appName = (window.settings && window.settings.title) || T('订阅', 'Subscription');
        if (act === 'clash') {
          location.href = 'clash://install-config?url=' + encodeURIComponent(copyTarget.url) + '&name=' + encodeURIComponent(appName);
          return;
        }
        if (act === 'hiddify') {
          location.href = 'hiddify://import/' + copyTarget.url + '#' + encodeURIComponent(appName);
        }
      }

      // 「捷径」里的一键订阅 / 续费订阅 / 购买订阅都已并入订阅卡，整行（含可点击外壳）
      // 都隐藏，不留空白可点区域。隐藏发生在 MutationObserver 的微任务里，早于下一帧绘制，
      // 所以刷新时不会再先闪现一下再消失。
      function pruneShortcutRows() {
        var card = document.querySelector('#app .n-card.vpscs-shortcuts');
        if (!card) {
          var headers = document.querySelectorAll('#app .n-card__header, #app .n-card-header, #app .n-card__header-main, #app .n-card-header__main');
          for (var i = 0; i < headers.length; i += 1) {
            if (/^(捷径|Shortcut)$/.test(headers[i].textContent.replace(/\s+/g, ''))) { card = headers[i].closest('.n-card'); break; }
          }
          if (!card) return;
          card.classList.add('vpscs-shortcuts');
        }
        var content = card.querySelector('.n-card__content') || card;
        var labels = ['一键订阅', '续费订阅', '购买订阅', '购买新订阅', 'Quick Subscription', 'Renewal Subscription', 'Purchase Subscription'];
        var pending = 0;
        labels.forEach(function (label) {
          var nodes = Array.prototype.slice.call(content.querySelectorAll('div,li,section'));
          var hits = nodes.filter(function (node) {
            var text = node.textContent.replace(/\s+/g, '');
            // 标题必须开头就出现，且整行只有标题 + 一句说明，避免误伤整个入口列表。
            return text.indexOf(label) === 0 && text.length < 90 && (node.querySelector('div') || node.tagName !== 'DIV');
          });
          var row = hits.filter(function (node) { return hits.indexOf(node.parentElement) === -1; })[0];
          if (!row) return;
          // 一路向上找到这一行真正带点击事件的外壳（文本仍以该标题开头才继续上升，
          // 避免把包含其它入口的整个列表容器一起隐藏掉）。
          var shell = row;
          while (shell.parentElement && shell.parentElement !== content) {
            var up = shell.parentElement;
            var upText = up.textContent.replace(/\s+/g, '');
            if (upText.indexOf(label) !== 0 || upText.length > 60) break;
            shell = up;
          }
          if (shell.style.display !== 'none') pending += 1;
          shell.style.setProperty('display', 'none', 'important');
          shell.style.setProperty('pointer-events', 'none', 'important');
        });
        // 清掉可能残留的空壳（无文字、无高度的行）
        Array.prototype.forEach.call(content.children, function (child) {
          if (child.style.display === 'none') return;
          if (!child.textContent.replace(/\s+/g, '') && !child.querySelector('img,svg')) {
            child.style.setProperty('display', 'none', 'important');
            child.style.setProperty('pointer-events', 'none', 'important');
          }
        });
        return pending;
      }
      // Some browsers finish restoring the cached Vue view without producing
      // another child-list mutation.  A light poll makes the enhancement
      // deterministic after refresh and stops doing work once it is rendered.
      setInterval(renderSubscriptionList, 900);
      setInterval(pruneShortcutRows, 900);
      setInterval(syncPlanShelf, 900);
      setInterval(enhancePlanPeriod, 900);
      // 语言切换后强制重绘注入的自定义界面（订阅卡片、商品架、弹窗），
      // 否则它们会停留在切换前的中文/英文。
      var lastLocale = window.vpscsLocale();
      setInterval(function () {
        var current = window.vpscsLocale();
        if (current === lastLocale) return;
        lastLocale = current;
        // 有缓存就立刻用新语言重画订阅卡片，避免等接口返回时闪一下 Loading。
        if (subscriptionItems.length) {
          var host = document.querySelector('.vpscs-subscription-host');
          if (host) paintSubscriptionList(host, subscriptionItems);
          else subscriptionHost = null;
        } else {
          subscriptionHost = null;
        }
        var shelf = document.getElementById('vpscs-plan-shelf');
        if (shelf) shelf.dataset.vpscsPainted = ''; // 逼商品架重画
        if (copyDialog && copyDialog.classList.contains('is-open')) renderCopyMenu();
      }, 700);
      // 页面停留期间跨过到期时间也要立刻下架，不用等用户刷新。
      setInterval(function () {
        if (!subscriptionItems.length || !/dashboard/i.test(location.hash)) return;
        var nowSec = Math.floor(Date.now() / 1000);
        var expired = subscriptionItems.some(function (item) {
          var expiredAt = Number(item.expired_at);
          return expiredAt > 0 && expiredAt <= nowSec;
        });
        if (!expired) return;
        subscriptionItems = [];
        if (subscriptionHost) subscriptionHost.replaceChildren();
        subscriptionHost = null;
        renderSubscriptionList();
      }, 60000);
    })();
  </script>

  {{-- 钱包充值：金额输入 + 固定金额 + 已接入支付通道，全部在居中弹窗内完成 --}}
  <style>
    .vpscs-rc-btn { display:inline-flex; align-items:center; gap:6px; min-height:32px; padding:0 16px; border:0; border-radius:8px; background:#7c3aed; color:#fff; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 6px 16px rgba(124,92,237,.35); }
    .vpscs-rc-btn:hover { background:#6d28d9; }
    /* 钱包卡片里放在余额下方的充值按钮 */
    .vpscs-rc-wallet-btn { margin-top:14px; min-height:38px; padding:0 26px; }
    .vpscs-rc-mask { position:fixed; inset:0; z-index:9999; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(0,0,0,.55); backdrop-filter:blur(3px); }
    .vpscs-rc-modal { position:relative; width:min(420px,100%); max-height:86vh; overflow:auto; border-radius:16px; background:#1c1d24; color:#e8eaf2; border:1px solid #333542; box-shadow:0 30px 80px rgba(0,0,0,.5); font-family:Inter,system-ui,sans-serif; }
    .vpscs-rc-modal::-webkit-scrollbar { width:6px }
    .vpscs-rc-modal::-webkit-scrollbar-thumb { background:#3d3f4e; border-radius:3px }
    .vpscs-rc-close { position:absolute; top:12px; right:14px; width:30px; height:30px; border:0; border-radius:8px; background:transparent; color:#9aa0b4; font-size:20px; line-height:1; cursor:pointer; }
    .vpscs-rc-close:hover { background:#2a2c36; color:#fff; }
    .vpscs-rc-head { padding:20px 22px 0; font-size:18px; font-weight:800; }
    .vpscs-rc-body { padding:16px 22px 22px; }
    .vpscs-rc-balance { margin:2px 0 14px; font-size:13px; color:#9aa0b4; }
    .vpscs-rc-amount { width:100%; box-sizing:border-box; padding:13px 14px; border:1px solid #3d3f4e; border-radius:10px; background:#24252e; color:#fff; font-size:22px; font-weight:700; text-align:center; outline:none; }
    .vpscs-rc-amount:focus { border-color:#7c3aed; }
    .vpscs-rc-fixed { display:flex; gap:10px; margin-top:14px; }
    .vpscs-rc-fixed button { flex:1; min-height:42px; border:1px solid #3d3f4e; border-radius:10px; background:#24252e; color:#d6d9e6; font-size:15px; font-weight:700; cursor:pointer; }
    .vpscs-rc-fixed button:hover { border-color:#7c3aed; color:#fff; }
    .vpscs-rc-fixed button.is-active { border-color:#7c3aed; background:#31224d; color:#fff; }
    .vpscs-rc-go { width:100%; min-height:46px; margin-top:18px; border:0; border-radius:10px; background:#7c3aed; color:#fff; font-size:15px; font-weight:800; cursor:pointer; }
    .vpscs-rc-go:hover { background:#6d28d9; }
    .vpscs-rc-go:disabled { opacity:.55; cursor:default; }
    .vpscs-rc-back { width:100%; min-height:40px; margin-top:10px; border:1px solid #3d3f4e; border-radius:10px; background:transparent; color:#b9bdcc; font-size:14px; cursor:pointer; }
    .vpscs-rc-back:hover { color:#fff; border-color:#5a5d6e; }
    .vpscs-rc-err { margin-top:12px; padding:10px 12px; border-radius:10px; background:#3a1d24; color:#fda4af; font-size:13px; display:none; }
    .vpscs-rc-err:empty { display:none }
    .vpscs-rc-method { display:flex; align-items:center; gap:12px; width:100%; box-sizing:border-box; padding:13px 14px; margin-top:10px; border:1px solid #3d3f4e; border-radius:12px; background:#24252e; color:#e8eaf2; text-align:left; cursor:pointer; }
    .vpscs-rc-method:hover { border-color:#5a5d6e; }
    .vpscs-rc-method.is-active { border-color:#7c3aed; background:#31224d; }
    .vpscs-rc-method img { width:26px; height:26px; border-radius:6px; object-fit:contain; background:#fff; }
    .vpscs-rc-method .vpscs-rc-m-name { flex:1; font-size:15px; font-weight:700; }
    .vpscs-rc-method .vpscs-rc-m-fee { font-size:12px; color:#9aa0b4; }
    .vpscs-rc-qr { margin:6px auto 0; width:240px; padding:12px; border-radius:14px; background:#fff; }
    .vpscs-rc-qr svg { display:block; width:100%; height:auto; }
    .vpscs-rc-qr-tip { margin-top:12px; text-align:center; font-size:13px; color:#9aa0b4; }
    .vpscs-rc-pay-amount { margin-top:8px; text-align:center; font-size:26px; font-weight:800; color:#fff; }
    .vpscs-rc-open-link { display:block; margin:14px auto 0; text-align:center; color:#a78bfa; font-size:13px; overflow-wrap:anywhere; }
    .vpscs-rc-done { text-align:center; padding:8px 0 4px; }
    .vpscs-rc-done .vpscs-rc-icon { width:64px; height:64px; margin:0 auto 14px; border-radius:50%; background:#12341f; color:#4ade80; font-size:34px; line-height:64px; }
    .vpscs-rc-done .vpscs-rc-done-title { font-size:18px; font-weight:800; color:#fff; }
    .vpscs-rc-done .vpscs-rc-done-sub { margin-top:8px; font-size:13px; color:#9aa0b4; }
  </style>
  <script>
  (function () {
    'use strict';
    var T = window.vpscsT;
    var FIXED_AMOUNTS = [100, 200, 500, 1000];

    // 后台实际把登录票据放在 VUE_NAIVE_ACCESS_TOKEN（JSON {value:"xx|yy"}）；
    // 用户中心接口（/api/v1/user/*）用裸 token，不带 Bearer 前缀。
    function token() {
      var raw = '';
      try {
        for (var i = 0; i < localStorage.length; i += 1) {
          var key = localStorage.key(i) || '';
          if (key.toUpperCase() === 'VUE_NAIVE_ACCESS_TOKEN') { raw = localStorage.getItem(key) || ''; break; }
        }
      } catch (_) {}
      if (!raw) raw = localStorage.getItem('access_token') || '';
      var t = raw;
      try {
        var saved = JSON.parse(raw);
        if (saved && typeof saved === 'object') {
          if (saved.expire && Number(saved.expire) <= Date.now()) return '';
          t = typeof saved.value === 'string' ? saved.value : '';
        }
      } catch (_) {}
      return typeof t === 'string' ? t : '';
    }

    function api(path, body) {
      var headers = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
      var t = token();
      if (t) headers.Authorization = t;
      return fetch('/api/v1/user/' + path, {
        method: body ? 'POST' : 'GET',
        headers: headers,
        credentials: 'same-origin',
        body: body ? JSON.stringify(body) : undefined
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (!r.ok || (j && j.status === 'fail')) {
            throw new Error((j && j.message) || T('请求失败（HTTP ' + r.status + '）', 'Request failed (HTTP ' + r.status + ')'));
          }
          return j ? (j.data !== undefined ? j.data : j) : null;
        });
      });
    }

    function fmtAmount(fen) {
      return '¥' + (Number(fen || 0) / 100).toFixed(2);
    }

    // ---- 弹窗 ----
    var modal = null;
    var state = { amount: 0, tradeNo: '', payAmount: 0, method: null, timer: null, busy: false, paid: false };

    // 只关弹窗，不动订单、不清轮询——步骤切换（金额→支付方式→二维码）都靠它。
    function closeModal() {
      if (modal) { modal.remove(); modal = null; }
    }

    // 用户主动关闭（×、遮罩、取消支付、返回）时调用：
    // 先向后端确认一次支付宝侧的付款状态，确实还没付才取消订单。
    // 之前这里无条件取消 + 清定时器，导致出二维码的同时订单就被撤掉、
    // 用户付了款也永远等不到到账提示。
    function destroy(cancelPending) {
      if (state.timer) { clearInterval(state.timer); state.timer = null; }
      var tradeNo = state.tradeNo;
      state.tradeNo = '';
      if (tradeNo && cancelPending !== false && !state.paid) {
        api('recharge/status', { trade_no: tradeNo }).then(function (res) {
          // status: 0 待支付 → 撤单；1/3 已付 → 入账由后端完成，不撤
          if (Number(res.status) === 0) return api('order/cancel', { trade_no: tradeNo });
        }).catch(function () {});
      }
      closeModal();
    }

    function showError(message) {
      var node = modal && modal.querySelector('[data-rc-err]');
      if (node) node.textContent = message || '';
    }

    function busyButtons(busy) {
      state.busy = busy;
      Array.prototype.forEach.call(modal.querySelectorAll('button[data-rc-go]'), function (b) {
        b.disabled = busy;
        b.textContent = busy ? T('请稍候…', 'Please wait…') : b.getAttribute('data-rc-text');
      });
    }

    function esc(value) {
      var div = document.createElement('div');
      div.textContent = value == null ? '' : String(value);
      return div.innerHTML;
    }

    function buildModal() {
      closeModal();
      modal = document.createElement('div');
      modal.className = 'vpscs-rc-mask';
      modal.innerHTML =
        '<div class="vpscs-rc-modal" role="dialog" aria-modal="true">' +
        '<button type="button" class="vpscs-rc-close" data-rc-close aria-label="' + T('关闭', 'Close') + '">×</button>' +
        '<div class="vpscs-rc-head">' + T('钱包充值', 'Wallet top-up') + '</div>' +
        '<div class="vpscs-rc-body" data-rc-body></div>' +
        '</div>';
      document.body.appendChild(modal);
      modal.addEventListener('click', function (event) {
        if (event.target === modal) destroy(true);
      });
      modal.querySelector('[data-rc-close]').addEventListener('click', function () { destroy(true); });
      return modal.querySelector('[data-rc-body]');
    }

    function stepAmount(prefill) {
      state.paid = false;
      var body = buildModal();
      body.innerHTML =
        '<div class="vpscs-rc-balance">' + T('充值到账户余额，支付完成后立即到账', 'Top up your balance — it is credited as soon as payment completes') + '</div>' +
        '<input class="vpscs-rc-amount" data-rc-amount type="number" min="0.1" max="100000" step="0.01" placeholder="' + T('输入充值金额（元）', 'Enter amount (CNY)') + '" />' +
        '<div class="vpscs-rc-fixed">' +
        FIXED_AMOUNTS.map(function (value) {
          return '<button type="button" data-rc-fixed="' + value + '">¥' + value + '</button>';
        }).join('') +
        '</div>' +
        '<button type="button" class="vpscs-rc-go" data-rc-go data-rc-text="' + T('下一步 · 选择支付方式', 'Next · choose payment method') + '">' + T('下一步 · 选择支付方式', 'Next · choose payment method') + '</button>' +
        '<div class="vpscs-rc-err" data-rc-err></div>';

      var input = body.querySelector('[data-rc-amount]');
      Array.prototype.forEach.call(body.querySelectorAll('[data-rc-fixed]'), function (button) {
        button.addEventListener('click', function () {
          Array.prototype.forEach.call(body.querySelectorAll('[data-rc-fixed]'), function (other) {
            other.classList.remove('is-active');
          });
          button.classList.add('is-active');
          input.value = button.getAttribute('data-rc-fixed');
        });
      });
      body.querySelector('[data-rc-go]').addEventListener('click', function () {
        var value = Number(input.value);
        if (!(value >= 0.1) || value > 100000) {
          showError(T('请输入 0.1 ~ 100000 之间的金额', 'Enter an amount between 0.1 and 100000'));
          return;
        }
        showError('');
        state.amount = Math.round(value * 100) / 100;
        stepMethods();
      });
      // 从钱包卡片的快捷金额按钮进来时，直接带入选中金额
      if (prefill) {
        input.value = String(prefill);
        var preset = body.querySelector('[data-rc-fixed="' + prefill + '"]');
        if (preset) preset.classList.add('is-active');
      }
      input.focus();
    }

    function stepMethods() {
      var body = buildModal();
      body.innerHTML = '<div class="vpscs-rc-balance">' + T('正在读取支付方式…', 'Loading payment methods…') + '</div>';
      Promise.all([
        api('recharge/create', { amount: state.amount }).catch(function (error) {
          throw new Error(T('创建充值订单失败：', 'Failed to create top-up order: ') + error.message);
        }),
        api('order/getPaymentMethod').catch(function () { return []; })
      ]).then(function (results) {
        var order = results[0];
        var methods = (results[1] || []).filter(function (item) { return Number(item.id) !== 0; });
        state.tradeNo = order.trade_no;
        if (!methods.length) {
          body.innerHTML =
            '<div class="vpscs-rc-balance">' + T('暂时没有可用的在线支付方式，请联系管理员。', 'No online payment method is available right now. Please contact the administrator.') + '</div>' +
            '<button type="button" class="vpscs-rc-back" data-rc-back>返回</button>';
          bindBack(body);
          return;
        }
        renderMethods(body, methods);
      }).catch(function (error) {
        body.innerHTML = '<div class="vpscs-rc-err" style="display:block">' + esc(error.message) + '</div>' +
          '<button type="button" class="vpscs-rc-back" data-rc-back>' + T('返回修改金额', 'Back to amount') + '</button>';
        bindBack(body);
      });
    }

    function bindBack(body) {
      var back = body.querySelector('[data-rc-back]');
      if (back) back.addEventListener('click', function () {
        destroy(true);
        stepAmount();
      });
    }

    function renderMethods(body, methods) {
      body.innerHTML =
        '<div class="vpscs-rc-balance">' + T('充值金额：', 'Top-up amount: ') + '<strong style="color:#fff;font-size:17px">' + fmtAmount(state.amount * 100) + '</strong></div>' +
        methods.map(function (item) {
          var icon = item.icon ? '<img src="' + esc(item.icon) + '" alt="" />' : '';
          var fee = Number(item.handling_fee_fixed || 0) || Number(item.handling_fee_percent || 0)
            ? '<div class="vpscs-rc-m-fee">' + T('可能含支付通道手续费', 'May include a payment channel fee') + '</div>' : '';
          return '<button type="button" class="vpscs-rc-method" data-rc-method="' + esc(item.id) + '">' + icon +
            '<span class="vpscs-rc-m-name">' + esc(item.name || T('在线支付', 'Online payment')) + '</span>' + fee + '</button>';
        }).join('') +
        '<button type="button" class="vpscs-rc-go" data-rc-go data-rc-text="' + T('立即支付', 'Pay now') + '" disabled>' + T('请先选择支付方式', 'Choose a payment method first') + '</button>' +
        '<button type="button" class="vpscs-rc-back" data-rc-back>返回</button>' +
        '<div class="vpscs-rc-err" data-rc-err></div>';

      var go = body.querySelector('[data-rc-go]');
      Array.prototype.forEach.call(body.querySelectorAll('[data-rc-method]'), function (button) {
        button.addEventListener('click', function () {
          Array.prototype.forEach.call(body.querySelectorAll('[data-rc-method]'), function (other) {
            other.classList.remove('is-active');
          });
          button.classList.add('is-active');
          state.method = button.getAttribute('data-rc-method');
          go.disabled = false;
          go.textContent = T('立即支付', 'Pay now');
        });
      });
      go.addEventListener('click', function () {
        if (!state.method || state.busy) return;
        busyButtons(true);
        showError('');
        api('recharge/checkout', { trade_no: state.tradeNo, method: state.method }).then(function (data) {
          busyButtons(false);
          startPolling();
          if (Number(data.type) === 0) stepQr(data);
          else if (Number(data.type) === 1) stepRedirect(data);
          else stepDone();
        }).catch(function (error) {
          busyButtons(false);
          showError(error.message);
        });
      });
      bindBack(body);
    }

    function stepQr(data) {
      state.payAmount = data.pay_amount;
      var body = buildModal();
      body.innerHTML =
        '<div class="vpscs-rc-pay-amount">¥' + esc(data.pay_amount) + '</div>' +
        '<div class="vpscs-rc-qr" data-rc-qr>' + (data.qrcode || '') + '</div>' +
        '<div class="vpscs-rc-qr-tip">' + T('请打开手机支付 App 扫码付款，支付后本弹窗自动到账', 'Scan the code with your mobile payment app; this dialog updates automatically after payment') + '</div>' +
        (data.data ? '<a class="vpscs-rc-open-link" href="' + esc(data.data) + '" target="_blank" rel="noopener">' + T('在浏览器中打开支付链接', 'Open payment link in browser') + '</a>' : '') +
        '<div class="vpscs-rc-qr-tip" data-rc-wait>' + T('等待支付中…', 'Waiting for payment…') + '</div>' +
        '<button type="button" class="vpscs-rc-back" data-rc-cancel>' + T('取消支付', 'Cancel payment') + '</button>';
      body.querySelector('[data-rc-cancel]').addEventListener('click', function () { destroy(true); });
      if (!data.qrcode) {
        var qr = body.querySelector('[data-rc-qr]');
        qr.textContent = T('二维码生成失败，请用下方链接打开支付', 'Failed to generate the QR code; use the link below to pay');
        qr.style.fontSize = '13px';
        qr.style.color = '#111';
        qr.style.padding = '16px';
      }
    }

    function stepRedirect(data) {
      state.payAmount = data.pay_amount;
      var body = buildModal();
      body.innerHTML =
        '<div class="vpscs-rc-pay-amount">¥' + esc(data.pay_amount) + '</div>' +
        '<div class="vpscs-rc-qr-tip">' + T('支付完成后回到本弹窗自动到账', 'Come back to this dialog after payment; it credits automatically') + '</div>' +
        '<button type="button" class="vpscs-rc-go" data-rc-open data-rc-text="' + T('前往收银台', 'Go to checkout') + '">' + T('前往收银台', 'Go to checkout') + '</button>' +
        '<div class="vpscs-rc-qr-tip" data-rc-wait>' + T('等待支付中…', 'Waiting for payment…') + '</div>' +
        '<button type="button" class="vpscs-rc-back" data-rc-cancel>' + T('取消支付', 'Cancel payment') + '</button>';
      body.querySelector('[data-rc-open]').addEventListener('click', function () {
        window.open(data.data, '_blank', 'noopener');
      });
      body.querySelector('[data-rc-cancel]').addEventListener('click', function () { destroy(true); });
    }

    function stepDone() {
      state.tradeNo = '';
      var body = buildModal();
      body.innerHTML =
        '<div class="vpscs-rc-done">' +
        '<div class="vpscs-rc-icon">✓</div>' +
        '<div class="vpscs-rc-done-title">' + T('充值成功', 'Top-up successful') + '</div>' +
        '<div class="vpscs-rc-done-sub">' + fmtAmount(state.amount * 100) + T(' 已到账，余额可直接用于下单支付', ' has been credited and can be used to pay for orders') + '</div>' +
        '</div>' +
        '<button type="button" class="vpscs-rc-go" data-rc-reload data-rc-text="' + T('刷新页面查看余额', 'Refresh to see balance') + '">' + T('刷新页面查看余额', 'Refresh to see balance') + '</button>' +
        '<button type="button" class="vpscs-rc-back" data-rc-finish>' + T('完成', 'Done') + '</button>';
      body.querySelector('[data-rc-reload]').addEventListener('click', function () { window.location.reload(); });
      body.querySelector('[data-rc-finish]').addEventListener('click', function () { destroy(); window.location.reload(); });
    }

    function startPolling() {
      if (state.timer) clearInterval(state.timer);
      var times = 0;
      state.timer = setInterval(function () {
        times += 1;
        if (!modal || times > 480) { destroy(true); return; }
        var wait = modal.querySelector('[data-rc-wait]');
        api('recharge/status', { trade_no: state.tradeNo }).then(function (res) {
          if (!modal) return;
          var status = Number(res && res.status);
          if (status === 1 || status === 3) {
            // 已入账：标记已付，走关闭流程时不会再发撤单请求。
            state.paid = true;
            destroy(false);
            stepDone();
          } else if (status === 2) {
            destroy(false);
            stepCancelled();
          } else if (wait) {
            wait.textContent = T('等待支付中…（已等待 ' + Math.round(times * 2.5) + ' 秒，支付后自动到账）', 'Waiting for payment… (' + Math.round(times * 2.5) + 's, credits automatically after payment)');
          }
        }).catch(function () {});
      }, 2500);
    }

    function stepCancelled() {
      var body = buildModal();
      body.innerHTML =
        '<div class="vpscs-rc-done">' +
        '<div class="vpscs-rc-icon" style="background:#3a2410;color:#fbbf24">!</div>' +
        '<div class="vpscs-rc-done-title">订单已取消</div>' +
        '<div class="vpscs-rc-done-sub">若您已完成付款，请重新发起充值，系统会自动确认并补入余额</div>' +
        '</div>' +
        '<button type="button" class="vpscs-rc-go" data-rc-go data-rc-text="重新充值" data-rc-retry>重新充值</button>' +
        '<button type="button" class="vpscs-rc-back" data-rc-finish>关闭</button>';
      body.querySelector('[data-rc-retry]').addEventListener('click', function () { state.paid = false; stepAmount(); });
      body.querySelector('[data-rc-finish]').addEventListener('click', function () { closeModal(); });
    }

    // ---- 往「我的钱包」卡片塞充值按钮（放在余额下方） ----
    function injectButton() {
      if (!document.body) return;
      var cards = document.querySelectorAll('.n-card');
      for (var i = 0; i < cards.length; i += 1) {
        var card = cards[i];
        var text = card.textContent || '';
        var isWallet = text.indexOf('我的钱包') !== -1 || text.indexOf('My Wallet') !== -1;
        var hasBalance = text.indexOf('账户余额') !== -1 || text.indexOf('Account Balance') !== -1 || text.indexOf('余额') !== -1;
        if (!isWallet || !hasBalance) continue;
        // 头部旧的按钮位置清掉（更早版本曾把按钮放在 header extra）
        Array.prototype.forEach.call(card.querySelectorAll('.n-card-header [data-vpscs-recharge]'), function (stale) { stale.remove(); });
        var host = card.querySelector('.n-card__content');
        if (!host) continue;
        // 快捷金额行已下线（弹窗里已有固定金额），出现即清掉
        Array.prototype.forEach.call(host.querySelectorAll('.vpscs-rc-quick'), function (stale) { stale.remove(); });
        if (host.querySelector('[data-vpscs-recharge]')) continue;
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'vpscs-rc-btn vpscs-rc-wallet-btn';
        button.setAttribute('data-vpscs-recharge', '1');
        button.textContent = T('充值', 'Top up');
        button.addEventListener('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          stepAmount();
        });
        host.appendChild(button);
      }
    }

    setInterval(injectButton, 1200);
    injectButton();
  })();

  // —— 个人中心重排：进入 #/profile 时给 body 挂 class。
  // Vue Router 4 的 hash 模式走 history.pushState，不会触发 hashchange，
  // 所以 pushState / replaceState 拦一层，再加低频 interval 兜底。
  (function () {
    function syncProfileLayout() {
      document.body.classList.toggle('vpscs-profile-page', /^#\/profile\b/.test(location.hash || ''));
    }
    addEventListener('hashchange', syncProfileLayout);
    ['pushState', 'replaceState'].forEach(function (name) {
      var original = history[name];
      if (!original || original.__vpscsProfileSync) return;
      var wrapped = function () {
        var result = original.apply(this, arguments);
        setTimeout(syncProfileLayout, 0);
        return result;
      };
      wrapped.__vpscsProfileSync = true;
      history[name] = wrapped;
    });
    setInterval(syncProfileLayout, 900);
    syncProfileLayout();
  })();

  // —— 个人中心「重置订阅信息」增强：注入订阅选择框，重置时只重置选中的那一条 ——
  (function () {
    'use strict';
    var T = window.vpscsT;
    function token() {
      var raw = '';
      try {
        for (var i = 0; i < localStorage.length; i += 1) {
          var key = localStorage.key(i) || '';
          if (key.toUpperCase() === 'VUE_NAIVE_ACCESS_TOKEN') { raw = localStorage.getItem(key) || ''; break; }
        }
      } catch (_) {}
      if (!raw) raw = localStorage.getItem('access_token') || '';
      try {
        var saved = JSON.parse(raw);
        if (saved && typeof saved === 'object') raw = typeof saved.value === 'string' ? saved.value : '';
      } catch (_) {}
      return typeof raw === 'string' ? raw : '';
    }
    function api(path) {
      var headers = { 'Accept': 'application/json' };
      var t = token();
      if (t) headers.Authorization = t;
      return fetch('/api/v1/user/' + path, { headers: headers, credentials: 'same-origin' }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (!r.ok || (j && j.status === 'fail')) throw new Error((j && j.message) || T('请求失败（HTTP ' + r.status + '）', 'Request failed (HTTP ' + r.status + ')'));
          return j ? (j.data !== undefined ? j.data : j) : null;
        });
      });
    }
    function onProfile() { return /^#\/profile\b/.test(location.hash || ''); }
    function resetCard() {
      var cards = document.querySelectorAll('.n-card');
      for (var i = 0; i < cards.length; i += 1) {
        if (/重置订阅信息|Reset Subscription/.test(cards[i].textContent || '')) return cards[i];
      }
      return null;
    }
    function noteNode(card) {
      var note = card.querySelector('[data-vpscs-reset-note]');
      if (!note) {
        note = document.createElement('div');
        note.className = 'vpscs-reset-note';
        note.setAttribute('data-vpscs-reset-note', '1');
        card.querySelector('.n-card__content').appendChild(note);
      }
      return note;
    }
    function optionLabel(s) {
      var exp = s.expired_at && Number(s.expired_at) !== 0 ? new Date(Number(s.expired_at) * 1000).toLocaleDateString(window.vpscsIsEn() ? 'en-US' : 'zh-CN', { hour12: false }) : T('长期有效', 'No expiry');
      var prefix = s.seq ? T('订阅', 'Sub ') + s.seq + ' · ' : '';
      return prefix + (s.name || T('未命名套餐', 'Unnamed plan')) + T('（', ' (') + exp + T('）', ')');
    }
    function refreshOptions(select) {
      api('getSubscriptions').then(function (list) {
        list = list || [];
        select.innerHTML = list.length
          ? list.map(function (s) { return '<option value="' + s.id + '">' + optionLabel(s) + '</option>'; }).join('')
          : '<option value="">' + T('当前账号', 'Current account') + '</option>';
      }).catch(function () { select.innerHTML = '<option value="">' + T('当前账号', 'Current account') + '</option>'; });
    }
    function paintSelect() {
      if (!onProfile()) return;
      var card = resetCard();
      if (!card) return;
      var select = card.querySelector('[data-vpscs-reset-value]');
      if (!select) {
        var content = card.querySelector('.n-card__content');
        if (!content) return;
        var holder = document.createElement('label');
        holder.className = 'vpscs-reset-pick';
        holder.setAttribute('data-vpscs-reset-select', '1');
        holder.innerHTML = '<span>' + T('选择要重置的订阅', 'Choose the subscription to reset') + '</span><select data-vpscs-reset-value></select>';
        content.insertBefore(holder, content.firstChild);
        select = holder.querySelector('select');
        refreshOptions(select);
      }
    }
    setInterval(paintSelect, 1200);
    paintSelect();

    // 拦截 SPA 自己的重置按钮（React 走根节点委托，capture 阶段先掐掉）
    document.addEventListener('click', function (event) {
      var button = event.target.closest && event.target.closest('.n-button--error-type');
      if (!button || !onProfile()) return;
      var card = resetCard();
      if (!card || !card.contains(button)) return;
      if (!/^(重置|Reset)/i.test((button.textContent || '').trim())) return;
      event.preventDefault();
      event.stopPropagation();
      var select = card.querySelector('[data-vpscs-reset-value]');
      var id = select ? select.value : '';
      var name = select && select.selectedOptions && select.selectedOptions[0] ? select.selectedOptions[0].textContent : T('当前账号', 'Current account');
      if (!window.confirm(T('确定重置「' + name + '」的订阅信息吗？\n重置后该订阅的链接与 UUID 会立即更换，旧链接马上失效。', 'Reset the subscription info for "' + name + '"?\nThe link and UUID will change immediately and the old link will stop working.'))) return;
      var note = noteNode(card);
      note.textContent = T('正在重置…', 'Resetting…');
      api('resetSecurity' + (id ? '?subscription_id=' + encodeURIComponent(id) : '')).then(function () {
        note.textContent = T('✅ 已重置「' + name + '」的订阅链接，旧链接已失效', '✅ Reset the link for "' + name + '". The old link no longer works.');
        window.setTimeout(function () { note.textContent = ''; }, 8000);
      }).catch(function (error) {
        note.textContent = '❌ ' + error.message;
        window.setTimeout(function () { note.textContent = ''; }, 8000);
      });
    }, true);
  })();
  </script>
</body>

</html>

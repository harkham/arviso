import { _ as __nuxt_component_0 } from './AppHeader-wzzzoPWQ.mjs';
import { _ as __nuxt_component_0$1 } from './nuxt-link-BpbBZu49.mjs';
import { mergeProps, withCtx, createTextVNode, defineComponent, shallowRef, getCurrentInstance, provide, cloneVNode, h, createElementBlock, useSSRContext } from 'vue';
import { ssrRenderAttrs, ssrRenderComponent } from 'vue/server-renderer';
import { _ as _export_sfc } from './server.mjs';
import '../nitro/nitro.mjs';
import 'node:http';
import 'node:https';
import 'node:events';
import 'node:buffer';
import 'node:fs';
import 'node:path';
import 'node:crypto';
import 'node:url';
import '../routes/renderer.mjs';
import 'vue-bundle-renderer/runtime';
import 'unhead/server';
import 'devalue';
import 'unhead/utils';
import 'vue-router';

defineComponent({
  name: "ServerPlaceholder",
  render() {
    return createElementBlock("div");
  }
});
const clientOnlySymbol = /* @__PURE__ */ Symbol.for("nuxt:client-only");
const __nuxt_component_2 = defineComponent({
  name: "ClientOnly",
  inheritAttrs: false,
  props: ["fallback", "placeholder", "placeholderTag", "fallbackTag"],
  ...false,
  setup(props, { slots, attrs }) {
    const mounted = shallowRef(false);
    const vm = getCurrentInstance();
    if (vm) {
      vm._nuxtClientOnly = true;
    }
    provide(clientOnlySymbol, true);
    return () => {
      if (mounted.value) {
        const vnodes = slots.default?.();
        if (vnodes && vnodes.length === 1) {
          return [cloneVNode(vnodes[0], attrs)];
        }
        return vnodes;
      }
      const slot = slots.fallback || slots.placeholder;
      if (slot) {
        return h(slot);
      }
      const fallbackStr = props.fallback || props.placeholder || "";
      const fallbackTag = props.fallbackTag || props.placeholderTag || "span";
      return createElementBlock(fallbackTag, attrs, fallbackStr);
    };
  }
});
const _sfc_main$1 = {};
function _sfc_ssrRender$1(_ctx, _push, _parent, _attrs) {
  _push(`<footer${ssrRenderAttrs(mergeProps({ class: "app-footer" }, _attrs))} data-v-e89cf85f><div class="container footer-content" data-v-e89cf85f><div class="copyright" data-v-e89cf85f> © 2024 ARVISO. All rights reserved. </div><div class="social-links" data-v-e89cf85f><a href="#" class="social-link" data-v-e89cf85f>Twitter</a><a href="#" class="social-link" data-v-e89cf85f>Instagram</a><a href="#" class="social-link" data-v-e89cf85f>LinkedIn</a></div></div></footer>`);
}
const _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("components/AppFooter.vue");
  return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
const __nuxt_component_3 = /* @__PURE__ */ Object.assign(_export_sfc(_sfc_main$1, [["ssrRender", _sfc_ssrRender$1], ["__scopeId", "data-v-e89cf85f"]]), { __name: "AppFooter" });
const _sfc_main = {};
function _sfc_ssrRender(_ctx, _push, _parent, _attrs) {
  const _component_AppHeader = __nuxt_component_0;
  const _component_NuxtLink = __nuxt_component_0$1;
  const _component_ClientOnly = __nuxt_component_2;
  const _component_AppFooter = __nuxt_component_3;
  _push(`<div${ssrRenderAttrs(mergeProps({ class: "page-wrapper" }, _attrs))} data-v-a6af70cd>`);
  _push(ssrRenderComponent(_component_AppHeader, null, null, _parent));
  _push(`<main data-v-a6af70cd><section class="hero" data-v-a6af70cd><div class="container hero-content" data-v-a6af70cd><div class="hero-text" data-v-a6af70cd><h1 class="hero-title" data-v-a6af70cd> Bring your products to <span class="gradient-text" data-v-a6af70cd>Life</span> in AR. </h1><p class="hero-subtitle" data-v-a6af70cd> Experience the future of e-commerce. No app required. Convert visitors into customers with immersive 3D &amp; Augmented Reality. </p><div class="hero-cta" data-v-a6af70cd>`);
  _push(ssrRenderComponent(_component_NuxtLink, {
    to: "/signup",
    class: "btn btn-primary btn-lg"
  }, {
    default: withCtx((_, _push2, _parent2, _scopeId) => {
      if (_push2) {
        _push2(`Start Free Trial`);
      } else {
        return [
          createTextVNode("Start Free Trial")
        ];
      }
    }),
    _: 1
  }, _parent));
  _push(`<button class="btn btn-outline btn-lg" data-v-a6af70cd>Watch Demo</button></div></div><div class="hero-model" data-v-a6af70cd><div class="model-wrapper" data-v-a6af70cd>`);
  _push(ssrRenderComponent(_component_ClientOnly, null, {}, _parent));
  _push(`</div></div></div><div class="glow glow-1" data-v-a6af70cd></div><div class="glow glow-2" data-v-a6af70cd></div></section><section class="features" data-v-a6af70cd><div class="container" data-v-a6af70cd><div class="feature-card" data-v-a6af70cd><h3 data-v-a6af70cd>Universal Compatibility</h3><p data-v-a6af70cd>Works on iPhone and Android without installing any app.</p></div><div class="feature-card" data-v-a6af70cd><h3 data-v-a6af70cd>Boost Conversion</h3><p data-v-a6af70cd>Customers are 94% more likely to buy after viewing in AR.</p></div><div class="feature-card" data-v-a6af70cd><h3 data-v-a6af70cd>Easy Integration</h3><p data-v-a6af70cd>Copy and paste one line of code to add to your store.</p></div></div></section></main>`);
  _push(ssrRenderComponent(_component_AppFooter, null, null, _parent));
  _push(`</div>`);
}
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("pages/index.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const index = /* @__PURE__ */ _export_sfc(_sfc_main, [["ssrRender", _sfc_ssrRender], ["__scopeId", "data-v-a6af70cd"]]);

export { index as default };
//# sourceMappingURL=index-DKnklMur.mjs.map

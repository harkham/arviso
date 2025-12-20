import { _ as __nuxt_component_0$1 } from './nuxt-link-BpbBZu49.mjs';
import { mergeProps, withCtx, createVNode, createTextVNode, useSSRContext } from 'vue';
import { ssrRenderAttrs, ssrRenderComponent } from 'vue/server-renderer';
import { _ as _export_sfc } from './server.mjs';

const _sfc_main = {};
function _sfc_ssrRender(_ctx, _push, _parent, _attrs) {
  const _component_NuxtLink = __nuxt_component_0$1;
  _push(`<header${ssrRenderAttrs(mergeProps({ class: "app-header" }, _attrs))} data-v-146eefb4><div class="container header-content" data-v-146eefb4>`);
  _push(ssrRenderComponent(_component_NuxtLink, {
    to: "/",
    class: "logo"
  }, {
    default: withCtx((_, _push2, _parent2, _scopeId) => {
      if (_push2) {
        _push2(`<span class="logo-text" data-v-146eefb4${_scopeId}>ARVISO</span><span class="logo-dot" data-v-146eefb4${_scopeId}>.</span>`);
      } else {
        return [
          createVNode("span", { class: "logo-text" }, "ARVISO"),
          createVNode("span", { class: "logo-dot" }, ".")
        ];
      }
    }),
    _: 1
  }, _parent));
  _push(`<nav class="nav-links" data-v-146eefb4></nav><div class="auth-buttons" data-v-146eefb4>`);
  _push(ssrRenderComponent(_component_NuxtLink, {
    to: "/login",
    class: "btn btn-ghost"
  }, {
    default: withCtx((_, _push2, _parent2, _scopeId) => {
      if (_push2) {
        _push2(`Log In`);
      } else {
        return [
          createTextVNode("Log In")
        ];
      }
    }),
    _: 1
  }, _parent));
  _push(ssrRenderComponent(_component_NuxtLink, {
    to: "/signup",
    class: "btn btn-primary"
  }, {
    default: withCtx((_, _push2, _parent2, _scopeId) => {
      if (_push2) {
        _push2(`Get Started`);
      } else {
        return [
          createTextVNode("Get Started")
        ];
      }
    }),
    _: 1
  }, _parent));
  _push(`</div></div></header>`);
}
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("components/AppHeader.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const __nuxt_component_0 = /* @__PURE__ */ Object.assign(_export_sfc(_sfc_main, [["ssrRender", _sfc_ssrRender], ["__scopeId", "data-v-146eefb4"]]), { __name: "AppHeader" });

export { __nuxt_component_0 as _ };
//# sourceMappingURL=AppHeader-wzzzoPWQ.mjs.map

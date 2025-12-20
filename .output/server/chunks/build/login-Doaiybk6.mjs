import { _ as __nuxt_component_0 } from './AppHeader-wzzzoPWQ.mjs';
import { _ as __nuxt_component_0$1 } from './nuxt-link-BpbBZu49.mjs';
import { mergeProps, withCtx, createTextVNode, useSSRContext } from 'vue';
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

const _sfc_main = {
  __name: "login",
  __ssrInlineRender: true,
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      const _component_AppHeader = __nuxt_component_0;
      const _component_NuxtLink = __nuxt_component_0$1;
      _push(`<div${ssrRenderAttrs(mergeProps({ class: "auth-page" }, _attrs))} data-v-468b03c2>`);
      _push(ssrRenderComponent(_component_AppHeader, null, null, _parent));
      _push(`<div class="auth-container" data-v-468b03c2><div class="auth-card" data-v-468b03c2><h2 data-v-468b03c2>Welcome Back</h2><p class="auth-subtitle" data-v-468b03c2>Sign in to your account</p><form class="auth-form" data-v-468b03c2><div class="form-group" data-v-468b03c2><label for="email" data-v-468b03c2>Email</label><input type="email" id="email" placeholder="name@company.com" required data-v-468b03c2></div><div class="form-group" data-v-468b03c2><label for="password" data-v-468b03c2>Password</label><input type="password" id="password" placeholder="••••••••" required data-v-468b03c2></div><button type="submit" class="btn btn-primary btn-block" data-v-468b03c2>Sign In</button></form><p class="auth-footer" data-v-468b03c2> Don&#39;t have an account? `);
      _push(ssrRenderComponent(_component_NuxtLink, { to: "/signup" }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Sign up`);
          } else {
            return [
              createTextVNode("Sign up")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p></div></div><div class="glow glow-1" data-v-468b03c2></div></div>`);
    };
  }
};
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("pages/login.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const login = /* @__PURE__ */ _export_sfc(_sfc_main, [["__scopeId", "data-v-468b03c2"]]);

export { login as default };
//# sourceMappingURL=login-Doaiybk6.mjs.map

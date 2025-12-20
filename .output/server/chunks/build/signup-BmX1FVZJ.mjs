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
  __name: "signup",
  __ssrInlineRender: true,
  setup(__props) {
    return (_ctx, _push, _parent, _attrs) => {
      const _component_AppHeader = __nuxt_component_0;
      const _component_NuxtLink = __nuxt_component_0$1;
      _push(`<div${ssrRenderAttrs(mergeProps({ class: "auth-page" }, _attrs))} data-v-440a48ca>`);
      _push(ssrRenderComponent(_component_AppHeader, null, null, _parent));
      _push(`<div class="auth-container" data-v-440a48ca><div class="auth-card" data-v-440a48ca><h2 data-v-440a48ca>Create Account</h2><p class="auth-subtitle" data-v-440a48ca>Start your 14-day free trial</p><form class="auth-form" data-v-440a48ca><div class="form-group" data-v-440a48ca><label for="name" data-v-440a48ca>Full Name</label><input type="text" id="name" placeholder="John Doe" required data-v-440a48ca></div><div class="form-group" data-v-440a48ca><label for="email" data-v-440a48ca>Email</label><input type="email" id="email" placeholder="name@company.com" required data-v-440a48ca></div><div class="form-group" data-v-440a48ca><label for="password" data-v-440a48ca>Password</label><input type="password" id="password" placeholder="Min. 8 characters" required data-v-440a48ca></div><button type="submit" class="btn btn-primary btn-block" data-v-440a48ca>Sign Up</button></form><p class="auth-footer" data-v-440a48ca> Already have an account? `);
      _push(ssrRenderComponent(_component_NuxtLink, { to: "/login" }, {
        default: withCtx((_, _push2, _parent2, _scopeId) => {
          if (_push2) {
            _push2(`Sign in`);
          } else {
            return [
              createTextVNode("Sign in")
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</p></div></div><div class="glow glow-1" data-v-440a48ca></div></div>`);
    };
  }
};
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("pages/signup.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const signup = /* @__PURE__ */ _export_sfc(_sfc_main, [["__scopeId", "data-v-440a48ca"]]);

export { signup as default };
//# sourceMappingURL=signup-BmX1FVZJ.mjs.map

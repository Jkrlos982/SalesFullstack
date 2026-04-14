import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import './style.css'
import App from './App.vue'
import { AllCommunityModule as AllChartsModule, ModuleRegistry as ChartsModuleRegistry } from 'ag-charts-community'
import { AllCommunityModule, ModuleRegistry } from 'ag-grid-community'

ChartsModuleRegistry.registerModules([AllChartsModule])
ModuleRegistry.registerModules([AllCommunityModule])

const app = createApp(App)
app.use(createPinia())
app.use(router)
app.mount('#app')

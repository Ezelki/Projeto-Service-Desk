import { Routes } from '@angular/router';

export const routes: Routes = [
  {
    path: '',
    redirectTo: 'login',
    pathMatch: 'full',
  },
  {
    path: 'login',
    loadComponent: () => import('./login/login.page').then( m => m.LoginPage)
  },
  {
    path: 'main',
    loadComponent: () => import('./main/main.page').then( m => m.MainPage)
  },
  {
    path: 'incidentes',
    loadComponent: () => import('./incidentes/incidentes.page').then( m => m.IncidentesPage)
  },
  {
    path: 'incluir-incidentes',
    loadComponent: () => import('./incluir-incidentes/incluir-incidentes.page').then( m => m.IncluirIncidentesPage)
  },
  {
    path: 'alterar-incidentes',
    loadComponent: () => import('./alterar-incidentes/alterar-incidentes.page').then( m => m.AlterarIncidentesPage)
  },
];

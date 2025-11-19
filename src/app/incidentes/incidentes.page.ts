import { Component, inject, OnInit } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { FormsModule } from '@angular/forms';

import {  IonHeader, IonToolbar, IonButtons, IonMenuButton, IonTitle, IonContent, IonList, IonIcon, IonButton, IonCardContent, IonCardSubtitle, IonCardTitle, IonCardHeader, IonCard, IonGrid, IonCol, IonRow, IonFab, IonFabButton } from '@ionic/angular/standalone';
import { CommonModule } from '@angular/common';
import { addIcons } from 'ionicons';
import { trashOutline, createOutline, addCircleSharp, add } from 'ionicons/icons';
import { Incidente } from '../models/incidente';
import { UsuarioLogado } from '../models/UsuarioLogado';
import { ApiServices } from '../service/api-service';
import { Observable } from 'rxjs';
import { HttpResponse } from '@capacitor/core';

@Component({
  selector: 'incidentes-page',
  templateUrl: './incidentes.page.html',
  styleUrls: ['./incidentes.page.scss'],
  imports: [IonHeader, IonToolbar, IonButtons, IonMenuButton, IonTitle, IonContent, IonList, IonIcon, IonButton, IonCardContent, IonCardSubtitle, IonCardTitle, IonCardHeader, IonCard, IonGrid, IonCol, IonRow, CommonModule, FormsModule, IonFab, IonFabButton],
})

export class IncidentesPage implements OnInit {
  public folder!: string;
  incidente!: Incidente;
  incidentes: Incidente[] = [];
  usuarioLogado!: UsuarioLogado;
  
  constructor(private router: Router,
              private activatedRoute: ActivatedRoute,
              private provider: ApiServices) {
    addIcons({ trashOutline, createOutline, addCircleSharp, add });
  }
  ngOnInit() {
     this.activatedRoute.queryParams.subscribe(params => {
      if (params['data']){
        const obj = JSON.parse(params['data']);
        this.usuarioLogado = {
        ...obj
        };
      }
     });
    this.listarIncidentes();
  }
  ionViewWillEnter() {
    this.listarIncidentes();
  }
  listarIncidentes() {
   let usuario = this.usuarioLogado.cod_usuario;
   let status = "Aberto";
   const query = `/incidentes/buscar?usuario=${usuario}&status=${status}`

   this.provider.buscarIncidentes(query).subscribe(
    {
      next:(response: any) => {
        this.incidentes = response.body;
      },
      error:(err) => {
        console.error('Erro ao buscar os Incidentes.', err);
      }
    }
   )
  }

  incluirIncidente(){
    this.router.navigate(['incluir-incidentes'], {
        queryParams: {data: JSON.stringify(this.usuarioLogado)}
    });
  }

  alterarIncidente(incidente: Incidente) {
    //console.log('Alterar incidente:', incidente);
    this.router.navigate(['alterar-incidentes'], {
      queryParams: {data: JSON.stringify(incidente)}
    });
  }

  excluirIncidente(incidente: Incidente) {
    const id = incidente.cod_incidente;
    const api = '/incidente';

    this.provider.excluirIncidente(id!, api).subscribe(
      {
        next: (response: any) => {
          console.log('Incidente excluído com sucesso.', response);

          this.listarIncidentes();
        },
        error: (err) => {
          console.error('Erro ao excluir incidente.', err);
        }
      }
    );
  }
}

import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { IonContent, IonHeader, IonTitle, IonToolbar, IonList, IonItem, IonInput, IonButton, IonButtons, IonSelect, IonSelectOption, IonTextarea } from '@ionic/angular/standalone';
import { ActivatedRoute, Router } from '@angular/router';
import { Incidente } from '../models/incidente';
import { ApiServices } from '../service/api-service';

@Component({
  selector: 'app-alterar-incidentes',
  templateUrl: './alterar-incidentes.page.html',
  styleUrls: ['./alterar-incidentes.page.scss'],
  standalone: true,
  imports: [IonContent, IonHeader, IonTitle, IonToolbar, CommonModule, FormsModule, IonList, IonItem, IonInput, IonButton,IonButtons, IonSelect, IonSelectOption, IonTextarea]
})
export class AlterarIncidentesPage implements OnInit {
  public incidente!: Incidente; // Defina o tipo correto para o incidente

  constructor(private activatedRoute: ActivatedRoute,
              private router: Router,
              private provider: ApiServices
  ) { }

  ngOnInit() {
    this.activatedRoute.queryParams.subscribe(params =>{
      if (params['data']){
        const obj = JSON.parse(params['data']);
        this.incidente = {
          ...obj
        };
      }
    });
    
  }
  salvarIncidente(){
    const api = '/incidente/'+this.incidente.cod_incidente;

    this.provider.alterarIncidente(this.incidente, api).subscribe(
      {
      next: (response:any) => 
        {
          let retorno = response.body as {success: boolean, mensagem:string};
          this.router.navigate(['incidentes']);
        },
      error: (err) => {
        console.error('Erro ao alterar incidente', err)
      }
      })
  }
  

  fechar() {
    this.router.navigate(['incidentes']);
  }

}

import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { IonButton, IonHeader, IonToolbar, IonTitle, IonButtons, IonContent, IonItem, IonInput, IonSelectOption, IonSelect, IonList, IonTextarea } from '@ionic/angular/standalone';
import { ActivatedRoute, Router } from '@angular/router';
import { UsuarioLogado } from '../models/UsuarioLogado';
import { Incidente } from '../models/incidente';
import { ApiServices } from '../service/api-service';

@Component({
  selector: 'app-incluir-incidentes',
  templateUrl: './incluir-incidentes.page.html',
  styleUrls: ['./incluir-incidentes.page.scss'],
  standalone: true,
  imports: [IonButton, IonHeader, IonToolbar, IonTitle, IonButtons, IonContent, IonItem, IonInput, IonSelectOption, IonSelect, FormsModule, IonList, IonTextarea]
})
export class IncluirIncidentesPage implements OnInit {
  public usuarioLogado?: UsuarioLogado; // Ajuste o tipo conforme necessário
  public incidente!: Incidente;

  constructor(private activatedRoute: ActivatedRoute,
              private router: Router,
              private provider: ApiServices
  ) { 
    this.incidente = {
      usuario: '',
      descricao: '',
      cod_usuario: 0, 
      status: '', 
      urgencia: '',
      dataAbertura: new Date(),
      dataPrevisao: new Date(),
    };
  }

  ngOnInit() {
    this.activatedRoute.queryParams.subscribe
    (params => {
      if (params['data']){
        let obj = JSON.parse(params['data']);
        this.usuarioLogado = {
          ...obj
        }
      }
    })
  }
  
  salvarIncidente() {
    const api = '/incidente';
    this.incidente!.cod_usuario = this.usuarioLogado!.cod_usuario;

    this.provider.incluirIncidente(this.incidente, api).subscribe({
        
          next:(response: any) => {
          let retorno = response.body as {success: boolean,
            mensagem: string};
            this.router.navigate(['incidentes']);
          },
          error: (err: any) => {
          console.error('Erro ao cadastrar incidente', err)
          }
        }
    );
  }

  fechar() {
    this.router.navigate(['incidentes']);
  }
}

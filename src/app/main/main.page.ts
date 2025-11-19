import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { IonContent, IonHeader, IonTitle, IonToolbar, IonMenuButton, IonButtons, IonCard, IonCardContent, IonGrid, IonCol, IonRow, IonIcon, IonButton, IonLabel } from '@ionic/angular/standalone';
import { UsuarioLogado } from '../models/UsuarioLogado';
import { ActivatedRoute, Router } from '@angular/router';
import { peopleOutline, newspaperOutline, homeOutline, logOutOutline, personOutline } from 'ionicons/icons';
import { addIcons } from 'ionicons';

@Component({
  selector: 'app-main',
  templateUrl: './main.page.html',
  styleUrls: ['./main.page.scss'],
  standalone: true,
  imports: [IonContent, IonHeader, IonTitle, IonToolbar, CommonModule, FormsModule, IonMenuButton, IonButtons, IonCard, IonCardContent, IonGrid, IonCol, IonRow, IonIcon, IonButton, IonLabel]
})
export class MainPage implements OnInit {
  public usuarioLogado?: UsuarioLogado;

  constructor(private activatedRoute: ActivatedRoute, private router: Router) { 
    addIcons({homeOutline,personOutline,newspaperOutline,logOutOutline,peopleOutline});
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
  abrirIncidentes(){
    this.router.navigate(['incidentes'], {
      queryParams:{data:JSON.stringify(this.usuarioLogado)}
    })
  }

}

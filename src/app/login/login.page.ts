import { Component, OnInit } from '@angular/core';
import { CommonModule, ɵnormalizeQueryParams } from '@angular/common';
import { FormBuilder, FormGroup, FormsModule, Validators, ReactiveFormsModule  } from '@angular/forms';
import { IonContent, IonHeader, IonTitle, IonToolbar, IonButton, IonInput, IonLabel, IonItem, IonCard, IonCardHeader, IonCardContent, IonCardTitle, IonIcon } from '@ionic/angular/standalone';
import { UsuarioLogado } from '../models/UsuarioLogado';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiServices } from '../service/api-service';

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: true,
  imports: [IonContent, IonHeader, IonTitle, IonToolbar, FormsModule, IonButton, IonInput, IonLabel, IonItem, IonCard, IonCardHeader, IonCardContent, IonCardTitle, ReactiveFormsModule, IonIcon, CommonModule],
})
export class LoginPage implements OnInit {
  loginForm:FormGroup;
  erroLogin?:boolean;
  usuarioLogado?:UsuarioLogado;
  constructor(private formBuilder: FormBuilder,
              private router: Router,
              private providerApi:ApiServices,
              private activatedRoute: ActivatedRoute
  ) {
    this.loginForm = formBuilder.group({
      email: ['paulo@eu.com.br', Validators.required],
      senha: ['123', Validators.required]
    });
    this.erroLogin = false;
   }

  ngOnInit() {
    
  }

  fazerLogin() {
   let email = this.loginForm.get('email')?.value;
   let senha = this.loginForm.get('senha')?.value;

   this.providerApi.logar('/login', email, senha).subscribe({
    next: (response: any) => {
      this.usuarioLogado = new UsuarioLogado();
      this.usuarioLogado.cod_usuario    = response.body.cod_usuario;
      this.usuarioLogado.nome           = response.body.nome;
      this.usuarioLogado.email          = response.body.email;
      this.usuarioLogado.autenticado    = response.body.autenticado;
      
      this.erroLogin = false;
      this.router.navigate(['main'], {
        queryParams: {data:JSON.stringify(this.usuarioLogado)}
      })
      
      },
      error: (err:any) => {
        this.erroLogin = true;
      }

   })

  }
}
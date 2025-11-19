import { Injectable } from "@angular/core";
import { Observable } from "rxjs";
import { HttpClient, HttpHeaders, HttpResponse } from "@angular/common/http";
import { UsuarioLogado } from "../models/UsuarioLogado";
import { Incidente } from "../models/incidente";

@Injectable({
    providedIn: 'root'

})

export class ApiServices{
    private serverUrl!: string;

    constructor(private http: HttpClient){
        this.serverUrl = 'http://localhost/servicedesk'
    }

    logar(api:string, login:string, senha:string):Observable<HttpResponse<any>>{
        const httpOptions = {
            headers: new HttpHeaders({'Content-Type': 'application/json'})
        };
        const url = this.serverUrl+api+"/"+login+"/"+senha;

        return this.http.get<UsuarioLogado>(url,{observe: 'response', ...httpOptions});
    }

    buscarIncidentes(api:string):Observable<HttpResponse<any>>{
            const httpOptions = {
                headers: new HttpHeaders({'Content-Type': 'application/json'})
            };
            const url = this.serverUrl+api;
            // Retorna os incidentes encontrados
            return this.http.get<Incidente>(url, { observe: 'response', ...httpOptions });
    }

    incluirIncidente(incidente: Incidente, api: string): Observable<HttpResponse<any>> {
        const httpOptions = {
            headers: new HttpHeaders({ 'Content-Type': 'application/json' })
        };
        const url = this.serverUrl + api;
        return this.http.post<HttpResponse<any>>(url, JSON.stringify(incidente), { observe: 'response', ...httpOptions });
    }

    alterarIncidente(incidente: Incidente, api: string): Observable<HttpResponse<any>> {
        const httpOptions = {
            headers: new HttpHeaders({ 'Content-Type': 'application/json' })
        };
        const url = this.serverUrl + api;
        return this.http.put<HttpResponse<any>>(url, JSON.stringify(incidente), { observe: 'response', ...httpOptions });
    }

    excluirIncidente(id: number, api: string):Observable<HttpResponse<any>> {
        const url = `${this.serverUrl}${api}/${id}`;
        return this.http.delete<HttpResponse<any>>(url, { observe: 'response' });
    }
}
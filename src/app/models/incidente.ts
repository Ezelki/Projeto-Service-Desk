export interface Incidente{
    cod_incidente?: number;
    assunto?: string;
    descricao: string; 
    dataAbertura?: Date;
    dataPrevisao?: Date;
    dataFechamento?: Date
    cod_usuario?: number;
    usuario: string;
    status: string; 
    atendente?: number;
    nomeatendente?: string;
    urgencia: string;
}


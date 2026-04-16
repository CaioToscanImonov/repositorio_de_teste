import {imonovLeads} from './core-leads.min.js'



var staticTokenImonov = "basic Njc4YzcwZWEtY2I4YS00OTVmLTliNTQtNGQ3NTgzYjdjMDI5OmVlZTVjZTdjLTM4MDctNGFiZi1iMDk5LWJhZjIyNDViNjlkYw==";
var staticNameCookie = "galoren-coockie";
var staticUserSi9 = "galoren-integracao";
var staticPassSi9 = encodeURIComponent("N5(oeVgSngB93x38X9)T");





/***

 * CONFIGURAÇÃO DO MÓDULO DE LEADS

 */

// imonovLeads.staticTokenImonov = 'basic ZTI0NjNmN2ItMzY4YS00ODZjLThhMGMtOTQwNDc0NmQ2OTI3OjcyNWFhZDM3LTZiODItNGU1ZC04MjZiLTNlMWYyNTZhOGFhYg==';

// imonovLeads.staticNameCookie = 'deumnomeunicoeexclusivoparacadacoockie';

// imonovLeads.staticUserSi9 = "casamoderna-imonov";

// imonovLeads.staticPassSi9 = "68w_91HVsM17fd)QvhBD";



    imonovLeads.staticTokenImonov = staticTokenImonov;

    imonovLeads.staticNameCookie = staticNameCookie;

    imonovLeads.staticUserSi9 = staticUserSi9;

    imonovLeads.staticPassSi9 = staticPassSi9;





/***

 * Functions visiveis

 */

window.actionEnviarContato = enviarContatoFn;       // Enviar Contado

window.setFeedbackImmobile = setFeedbackImmobileFn; // Contato (feedback imóvel)

window.fakeDados = fakeDadosFn;                     // Setar dados falsos para teste

window.closeMsgSuccessImoLead = closeMensageSuccess;// Limpa mensagem de sucesso request





/***

 * SE EXISTIR O COOKIE ENTÃO BUSQUE O INTERESSADO

 */

let idInteressadoByCookie = imonovLeads.getCookie(imonovLeads.staticNameCookie);



if (idInteressadoByCookie) {

    (async () => {

        await getInteressado(idInteressadoByCookie);

    })();

}



/***

 * Valida ação de envio caso não autorizado e persiste o envio

 */

async function handleErrors(response) {



    // Persistencia caso der erro 401

    if(response.status === 401){

        window.sessionStorage.removeItem('tokenLeadsImonov');

        await imonovLeads.generateToken();



        // Se houver cookie então busque

        if(idInteressadoByCookie)

            await getInteressado(idInteressadoByCookie);

        else

            enviarContatoFn();

    }



    if (!response.ok) {

        throw Error(response.statusText);

    }



    return response.json();

}





/***

 * Dados falsos para testar

 */

function fakeDadosFn() {

    var clienteFake = {

        name: "Vinícius Magnabosco",

        classification: "high",

        interestedIn: "buy",

        source: "46999838737",

        cellNumber: "46999838737",

        phoneNumber: "46999838737",

        email: "vh.magna@gmail.com",

        observation: "Teste Teste Teste Teste Teste Teste",

    }

    setInteressadoFn(clienteFake);

}





/***

 * DEFININDO A FUNÇÃO DE ENVIO DO BUTTON

 */

async function enviarContatoFn() {



    /***

     * Validar as informações antes de enviar

     */

    let cliente = {

        id: document.getElementById("idLeadSi9").value,

        name: document.getElementById("nameLeadSi9").value,

        classification: document.getElementById("classificationLeadSi9").value,

        interestedIn: document.getElementById("interestedInLeadSi9").value,

        source: document.getElementById("sourceLeadSi9").value,

        phoneNumber: document.getElementById("phoneNumber").value,

        email: document.getElementById("emailLeadSi9").value,

        observation: document.getElementById("observationLeadSi9").value,

    }



    /***

     * Envia para o Core-Leads

     */

    await imonovLeads.enviarContato(cliente);

}



var dataOriginal = document.getElementById("immobilePropertyObs").value;

var partesData = dataOriginal.split("-");

var dataFormatada = partesData[2] + "/" + partesData[1] + "/" + partesData[0];







async function getInteressado(idInteressado) {

    let tokenSession1hora = await imonovLeads.generateToken();



    let tokenSendAcess = tokenSession1hora.result.token_type.toString() + " " +

        tokenSession1hora.result.access_token.toString();



    let myHeaders = new Headers();

    myHeaders.append("Authorization", tokenSendAcess);

    let requestOptions = {method: 'GET', headers: myHeaders};



    fetch("https://api.si9sistemas.com.br/imobilsi9-api/lead/" + idInteressado, requestOptions)

        .then(handleErrors)

        .then(async (response) => {

            let resultado = await response;



            /***

             * Manipulação Retorno Interessado

             */

            console.log('Retorno Interessado', resultado);



            setInteressadoFn(resultado);



        }).catch((error) => {

        console.log("catch => "+error)

    });

}



function removeAcento (text)

{       

    text = text.replace('(','');

    text = text.replace(')','');

    text = text.replace('-','');

    text = text.replace(' ','');

    return text;                 

}



/***

 * TODO // ( tem que ver com o tio luiz para ele não retornar nem um

 * TODO // contato pessoal do interessado e conseguir identificar isso

 * TODO // com o id na hora de receber ... )

 */

function setInteressadoFn(resultado) {

    document.getElementById("idLeadSi9").value = resultado.id ? resultado.id : null;

    document.getElementById("nameLeadSi9").value = resultado.name ? resultado.name : null;

}





/***

 * DEFININDO A FUNÇÃO DE ENVIO FEEDBACK DENTRO DO IMÓVEL DO BUTTON

 */

async function setFeedbackImmobileFn(){





    if(!document.getElementById("nameLeadSi9").value){

      alert('O campo Nome é obrigatório.');

      document.getElementById("nameLeadSi9").focus(); 



    }else{

        if(!document.getElementById("emailLeadSi9").value){

            alert('O campo E-mail é obrigatório.');

            document.getElementById("emailLeadSi9").focus(); 

                

        }else{



            if(document.getElementById("emailLeadSi9").value.indexOf('@')!="-1"){



                if(!document.getElementById("phoneNumber").value){

                    alert('O campo Telefone é obrigatório.');

                    document.getElementById("phoneNumber").focus(); 

                        

                }else{

                    if(document.getElementById("phoneNumber").value.length < 10 || document.getElementById("phoneNumber").value.length >11){

                        alert('Por favor, digite um número de telefone/celular válido. Exemplo: (DD) NNNNN-NNNN')

                    }else{

                        let re = /[a-z-A-Z-/\W|_/]/;

                        let srt = document.getElementById("phoneNumber").value;

                        let valuesrt = srt.search(re);

                        if(valuesrt==-1){

                            if(!document.getElementById("immobilePropertyObs").value){

                                alert('O campo Mensagem é obrigatório.');

                                document.getElementById("immobilePropertyObs").focus(); 

                                            

                            }else{

                                let cliente = {

                                    name: document.getElementById("nameLeadSi9").value,

                                    classification: document.getElementById("classificationLeadSi9").value,

                                    interestedIn: document.getElementById("interestedInLeadSi9").value,

                                    source: document.getElementById("sourceLeadSi9").value,

                                    phoneNumber: removeAcento(document.getElementById("phoneNumber").value),

                                    email: document.getElementById("emailLeadSi9").value,

                                    observation: "Data de nascimento: " + document.getElementById("dataFormatada").value + "\n" + "Cidade: " + document.getElementById("cidade").value + "\n" + "Já possui imóvel em Marialva: " + document.getElementById("maralva").value + "\n" + "Qual valor deseja investir: " + document.getElementById("investir").value + "\n" + "Qual canal deseja ser contatado: " + document.getElementById("contatado").value,

                                    contacts: [{

                                        propertyId:document.getElementById("idImmobileProperty").value,

                                        observation: "Data de nascimento: " + document.getElementById("dataFormatada").value + "\n" + "Cidade: " + document.getElementById("cidade").value + "\n" + "Já possui imóvel em Marialva: " + document.getElementById("maralva").value + "\n" + "Qual valor deseja investir: " + document.getElementById("investir").value + "\n" + "Qual canal deseja ser contatado: " + document.getElementById("contatado").value

                                    }]

                                }

                                await imonovLeads.enviarContato(cliente);

                            }



                        }else{

                            alert('Por favor, digite o telefone/celular no formato correto sem letras, espaços, parênteses ou hífens.');

                            document.getElementById("phoneNumber").focus();

                        }

                    }

                }



            }else{

                alert('Por favor, digite um e-mail válido. Exemplo: seuemail@dominio.com.br');

            }            

        }

    }

    

}





/***

 * Btn limpar mensagem retorno (ação não necessária)

 */

function closeMensageSuccess() {

    document.getElementById("imonov-lead-msg").innerHTML = "";

}


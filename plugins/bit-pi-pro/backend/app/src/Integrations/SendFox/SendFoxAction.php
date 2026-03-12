<?php

namespace BitApps\PiPro\src\Integrations\SendFox;

// Prevent direct script access
if (!\defined('ABSPATH')) {
    exit;
}

use BitApps\Pi\Deps\BitApps\WPKit\Http\Client\HttpClient;
use BitApps\Pi\Helpers\Utility;
use BitApps\Pi\src\Authorization\AuthorizationFactory;
use BitApps\Pi\src\Authorization\AuthorizationType;
use BitApps\Pi\src\Flow\NodeInfoProvider;
use BitApps\Pi\src\Interfaces\ActionInterface;

class SendFoxAction implements ActionInterface
{
    private NodeInfoProvider $nodeInfoProvider;

    private SendFoxService $sendFoxService;

    public function __construct(NodeInfoProvider $nodeInfoProvider)
    {
        $this->nodeInfoProvider = $nodeInfoProvider;
    }

    public function execute(): array
    {
        $executedNodeAction = $this->executeSendFoxAction();

        return Utility::formatResponseData(
            $executedNodeAction['status_code'],
            $executedNodeAction['payload'],
            $executedNodeAction['response']
        );
    }

    private function executeMachine($machineSlug, $data, $configs)
    {
        switch ($machineSlug) {
            case 'createContact':
                return $this->sendFoxService->createContact($data);

            case 'createList':
                return $this->sendFoxService->createList($data);

            case 'getContactById':
                return $this->sendFoxService->getContactById($data['contact']);

            case 'getContactByEmail':
                return $this->sendFoxService->getContactByEmail($data);

            case 'listContacts':
                return $this->sendFoxService->listContacts();

            case 'getLists':
                return $this->sendFoxService->getLists();

            case 'removeContactFromList':
                return $this->sendFoxService->removeContactFromList($configs['list-id']['value'], $configs['contact-id']['value']);

            case 'unsubscribeContact':
                return $this->sendFoxService->unsubscribeContact($data);
        }
    }

    private function executeSendFoxAction(): array
    {
        $machineSlug = $this->nodeInfoProvider->getMachineSlug();
        $data = $this->nodeInfoProvider->getFieldMapData();
        $configs = $this->nodeInfoProvider->getFieldMapConfigs();
        $connectionId = $this->nodeInfoProvider->getFieldMapConfigs('connection-id.value');

        $tokenAuthorization = AuthorizationFactory::getAuthorizationHandler(
            AuthorizationType::API_KEY,
            $connectionId
        );

        $apiKey = $tokenAuthorization->getAccessToken();

        $httpClient = new HttpClient(
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ]
        );

        $this->sendFoxService = new SendFoxService($httpClient);

        return $this->executeMachine($machineSlug, $data, $configs);
    }
}

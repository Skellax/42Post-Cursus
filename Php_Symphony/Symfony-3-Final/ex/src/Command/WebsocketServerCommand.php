<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Wrench\Server;
use Wrench\Application\Application;

#[AsCommand(
    name: 'websocket:server',
    description: 'Starts the WebSocket server to broadcast post updates',
)]
class WebsocketServerCommand extends Command
{
    public function __construct()
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $server = new Server('ws://0.0.0.0:8080', [
            'allowed_origins' => ['*']
        ]);

        $server->registerApplication('posts', new class extends Application {
            private array $clients = [];

            public function onConnect($connection)
            {
                $this->clients[] = $connection;
            }

            public function onDisconnect($connection)
            {
                $this->clients = array_filter($this->clients, fn($c) => $c !== $connection);
            }

            public function onData($data, $connection)
            {
                foreach ($this->clients as $client) {
                    if ($client !== $connection) {
                        $client->send($data);
                    }
                }
            }
        });

        $output->writeln("WebSocket server running on ws://localhost:8080");

        $server->run();

        return Command::SUCCESS;
    }
}

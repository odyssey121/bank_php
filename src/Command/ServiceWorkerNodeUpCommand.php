<?php
declare(strict_types=1);

namespace Command;


use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use PhpAmqpLib\Connection\AMQPStreamConnection;

class ServiceWorkerNodeUpCommand extends Command
{
    /**
     * @inheritdoc
     */
    protected static $defaultName = 'service:worker-up';

    protected function configure()
    {
        $this
            ->setHelp('Starts service node');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        echo "command started";
        $connection = new AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
        $channel = $connection->channel();

        $callback = function ($msg) {
            echo ' [x] Received ', $msg->body, "\n";
        };

        $channel->basic_consume('hello', '', false, true, false, false, $callback);

        try {
            $channel->consume();
        } catch (\Throwable $exception) {
            echo $exception->getMessage();
        }

        echo " [*] Waiting for messages. To exit press CTRL+C\n";


        return Command::SUCCESS;
    }

}

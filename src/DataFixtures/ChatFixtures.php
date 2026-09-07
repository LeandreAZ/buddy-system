<?php

namespace App\DataFixtures;

use App\Factory\ChatFactory;
use App\Factory\MessageFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ChatFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $chats = ChatFactory::createMany(20);

        foreach ($chats as $chat) {
            $participants = $chat->getParticipants()->toArray();

            if (empty($participants)) {
                continue;
            }

            MessageFactory::createMany(
                random_int(5, 20),
                function () use ($chat, $participants) {
                    return [
                        'chat' => $chat,
                        'envoyeur' => $participants[array_rand($participants)],
                    ];
                }
            );
        }
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}

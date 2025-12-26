# OpenAPIClient-php

# Introduction
Welcome to the reference for the Lichess API! Lichess is free/libre,
open-source chess server powered by volunteers and donations.
- Get help in the [Lichess Discord channel](https://discord.gg/lichess)
- API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/)
- API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui)
- [Contribute to this documentation on Github](https://github.com/lichess-org/api)
- Check out [Lichess widgets to embed in your website](https://lichess.org/developers)
- [Download all Lichess rated games](https://database.lichess.org/)
- [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles)
- [Download all evaluated positions](https://database.lichess.org/#evals)

## Endpoint
All requests go to `https://lichess.org` (unless otherwise specified).

## Clients
- [Python general API](https://github.com/lichess-org/berserk)
- [MicroPython general API](https://github.com/mkomon/uberserk)
- [Python general API - async](https://pypi.org/project/async-lichess-sdk)
- [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot)
- [Python Board API for Certabo](https://github.com/haklein/certabo-lichess)
- [Java general API](https://github.com/tors42/chariot)
- [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine)
- [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET)
- [.NET general API](https://github.com/Dblike/LichessSharp)

## Rate limiting
All requests are rate limited using various strategies,
to ensure the API remains responsive for everyone.
Only make one request at a time.
If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429),
please wait a full minute before resuming API usage.

## Streaming with ND-JSON
Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.

Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.

## Authentication
### Which authentication method is right for me?
[Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)

### Personal Access Token
Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow.
- [Generate a personal access token](https://lichess.org/account/oauth/token)
- `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"`
- [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)

### Token Security
- Keep your tokens secret. Do not share them in public repositories or public forums.
- Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account.
- Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users.
- If you suspect a token has been compromised, revoke it immediately.

To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).

### Authorization Code Flow with PKCE
The authorization code flow with PKCE allows your users to **login with Lichess**.
Lichess supports unregistered and public clients (no client authentication, choose any unique client id).
The only accepted code challenge method is `S256`.
Access tokens are long-lived (expect one year), unless they are revoked.
Refresh tokens are not supported.

See the [documentation for the OAuth endpoints](#tag/OAuth) or
the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.

- [Demo app](https://lichess-org.github.io/api-demo/)
- [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app)
- [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask)
- [Java example](https://github.com/tors42/lichess-oauth-pkce-app)
- [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)

#### Real life examples
- [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants))
- [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour))
- [English Chess Federation](https://ecf.octoknight.com/)
- [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)

### Token format
Access tokens and authorization codes match `^[A-Za-z0-9_]+$`.
The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters.
By convention tokens have a recognizable prefix, but do not rely on this.


For more information, please visit [https://lichess.org/api](https://lichess.org/api).

## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/OpenAPIClient-php/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



// Configure OAuth2 access token for authorization: OAuth2
$config = Lichess\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Lichess\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->account();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->account: ', $e->getMessage(), PHP_EOL;
}

```

## API Endpoints

All URIs are relative to *https://lichess.org*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AccountApi* | [**account**](docs/Api/AccountApi.md#account) | **GET** /api/account/preferences | Get my preferences
*AccountApi* | [**accountEmail**](docs/Api/AccountApi.md#accountemail) | **GET** /api/account/email | Get my email address
*AccountApi* | [**accountKid**](docs/Api/AccountApi.md#accountkid) | **GET** /api/account/kid | Get my kid mode status
*AccountApi* | [**accountKidPost**](docs/Api/AccountApi.md#accountkidpost) | **POST** /api/account/kid | Set my kid mode status
*AccountApi* | [**accountMe**](docs/Api/AccountApi.md#accountme) | **GET** /api/account | Get my profile
*AccountApi* | [**timeline**](docs/Api/AccountApi.md#timeline) | **GET** /api/timeline | Get my timeline
*AnalysisApi* | [**apiCloudEval**](docs/Api/AnalysisApi.md#apicloudeval) | **GET** /api/cloud-eval | Get cloud evaluation of a position.
*BoardApi* | [**apiBoardSeek**](docs/Api/BoardApi.md#apiboardseek) | **POST** /api/board/seek | Create a seek
*BoardApi* | [**apiStreamEvent**](docs/Api/BoardApi.md#apistreamevent) | **GET** /api/stream/event | Stream incoming events
*BoardApi* | [**boardGameAbort**](docs/Api/BoardApi.md#boardgameabort) | **POST** /api/board/game/{gameId}/abort | Abort a game
*BoardApi* | [**boardGameBerserk**](docs/Api/BoardApi.md#boardgameberserk) | **POST** /api/board/game/{gameId}/berserk | Berserk a tournament game
*BoardApi* | [**boardGameChatGet**](docs/Api/BoardApi.md#boardgamechatget) | **GET** /api/board/game/{gameId}/chat | Fetch the game chat
*BoardApi* | [**boardGameChatPost**](docs/Api/BoardApi.md#boardgamechatpost) | **POST** /api/board/game/{gameId}/chat | Write in the chat
*BoardApi* | [**boardGameClaimDraw**](docs/Api/BoardApi.md#boardgameclaimdraw) | **POST** /api/board/game/{gameId}/claim-draw | Claim draw of a game
*BoardApi* | [**boardGameClaimVictory**](docs/Api/BoardApi.md#boardgameclaimvictory) | **POST** /api/board/game/{gameId}/claim-victory | Claim victory of a game
*BoardApi* | [**boardGameDraw**](docs/Api/BoardApi.md#boardgamedraw) | **POST** /api/board/game/{gameId}/draw/{accept} | Handle draw offers
*BoardApi* | [**boardGameMove**](docs/Api/BoardApi.md#boardgamemove) | **POST** /api/board/game/{gameId}/move/{move} | Make a Board move
*BoardApi* | [**boardGameResign**](docs/Api/BoardApi.md#boardgameresign) | **POST** /api/board/game/{gameId}/resign | Resign a game
*BoardApi* | [**boardGameStream**](docs/Api/BoardApi.md#boardgamestream) | **GET** /api/board/game/stream/{gameId} | Stream Board game state
*BoardApi* | [**boardGameTakeback**](docs/Api/BoardApi.md#boardgametakeback) | **POST** /api/board/game/{gameId}/takeback/{accept} | Handle takeback offers
*BotApi* | [**apiBotOnline**](docs/Api/BotApi.md#apibotonline) | **GET** /api/bot/online | Get online bots
*BotApi* | [**apiStreamEvent**](docs/Api/BotApi.md#apistreamevent) | **GET** /api/stream/event | Stream incoming events
*BotApi* | [**botAccountUpgrade**](docs/Api/BotApi.md#botaccountupgrade) | **POST** /api/bot/account/upgrade | Upgrade to Bot account
*BotApi* | [**botGameAbort**](docs/Api/BotApi.md#botgameabort) | **POST** /api/bot/game/{gameId}/abort | Abort a game
*BotApi* | [**botGameChat**](docs/Api/BotApi.md#botgamechat) | **POST** /api/bot/game/{gameId}/chat | Write in the chat
*BotApi* | [**botGameChatGet**](docs/Api/BotApi.md#botgamechatget) | **GET** /api/bot/game/{gameId}/chat | Fetch the game chat
*BotApi* | [**botGameClaimDraw**](docs/Api/BotApi.md#botgameclaimdraw) | **POST** /api/bot/game/{gameId}/claim-draw | Claim draw of a game
*BotApi* | [**botGameClaimVictory**](docs/Api/BotApi.md#botgameclaimvictory) | **POST** /api/bot/game/{gameId}/claim-victory | Claim victory of a game
*BotApi* | [**botGameDraw**](docs/Api/BotApi.md#botgamedraw) | **POST** /api/bot/game/{gameId}/draw/{accept} | Handle draw offers
*BotApi* | [**botGameMove**](docs/Api/BotApi.md#botgamemove) | **POST** /api/bot/game/{gameId}/move/{move} | Make a Bot move
*BotApi* | [**botGameResign**](docs/Api/BotApi.md#botgameresign) | **POST** /api/bot/game/{gameId}/resign | Resign a game
*BotApi* | [**botGameStream**](docs/Api/BotApi.md#botgamestream) | **GET** /api/bot/game/stream/{gameId} | Stream Bot game state
*BotApi* | [**botGameTakeback**](docs/Api/BotApi.md#botgametakeback) | **POST** /api/bot/game/{gameId}/takeback/{accept} | Handle takeback offers
*BroadcastsApi* | [**broadcastAllRoundsPgn**](docs/Api/BroadcastsApi.md#broadcastallroundspgn) | **GET** /api/broadcast/{broadcastTournamentId}.pgn | Export all rounds as PGN
*BroadcastsApi* | [**broadcastMyRoundsGet**](docs/Api/BroadcastsApi.md#broadcastmyroundsget) | **GET** /api/broadcast/my-rounds | Get your broadcast rounds
*BroadcastsApi* | [**broadcastPlayerGet**](docs/Api/BroadcastsApi.md#broadcastplayerget) | **GET** /broadcast/{broadcastTournamentId}/players/{playerId} | Get a player of a broadcast
*BroadcastsApi* | [**broadcastPlayersGet**](docs/Api/BroadcastsApi.md#broadcastplayersget) | **GET** /broadcast/{broadcastTournamentId}/players | Get players of a broadcast
*BroadcastsApi* | [**broadcastPush**](docs/Api/BroadcastsApi.md#broadcastpush) | **POST** /api/broadcast/round/{broadcastRoundId}/push | Push PGN to a broadcast round
*BroadcastsApi* | [**broadcastRoundCreate**](docs/Api/BroadcastsApi.md#broadcastroundcreate) | **POST** /broadcast/{broadcastTournamentId}/new | Create a broadcast round
*BroadcastsApi* | [**broadcastRoundGet**](docs/Api/BroadcastsApi.md#broadcastroundget) | **GET** /api/broadcast/{broadcastTournamentSlug}/{broadcastRoundSlug}/{broadcastRoundId} | Get a broadcast round
*BroadcastsApi* | [**broadcastRoundPgn**](docs/Api/BroadcastsApi.md#broadcastroundpgn) | **GET** /api/broadcast/round/{broadcastRoundId}.pgn | Export one round as PGN
*BroadcastsApi* | [**broadcastRoundReset**](docs/Api/BroadcastsApi.md#broadcastroundreset) | **POST** /api/broadcast/round/{broadcastRoundId}/reset | Reset a broadcast round
*BroadcastsApi* | [**broadcastRoundUpdate**](docs/Api/BroadcastsApi.md#broadcastroundupdate) | **POST** /broadcast/round/{broadcastRoundId}/edit | Update a broadcast round
*BroadcastsApi* | [**broadcastStreamRoundPgn**](docs/Api/BroadcastsApi.md#broadcaststreamroundpgn) | **GET** /api/stream/broadcast/round/{broadcastRoundId}.pgn | Stream an ongoing broadcast round as PGN
*BroadcastsApi* | [**broadcastTourCreate**](docs/Api/BroadcastsApi.md#broadcasttourcreate) | **POST** /broadcast/new | Create a broadcast tournament
*BroadcastsApi* | [**broadcastTourGet**](docs/Api/BroadcastsApi.md#broadcasttourget) | **GET** /api/broadcast/{broadcastTournamentId} | Get a broadcast tournament
*BroadcastsApi* | [**broadcastTourUpdate**](docs/Api/BroadcastsApi.md#broadcasttourupdate) | **POST** /broadcast/{broadcastTournamentId}/edit | Update your broadcast tournament
*BroadcastsApi* | [**broadcastsByUser**](docs/Api/BroadcastsApi.md#broadcastsbyuser) | **GET** /api/broadcast/by/{username} | Get broadcasts created by a user
*BroadcastsApi* | [**broadcastsOfficial**](docs/Api/BroadcastsApi.md#broadcastsofficial) | **GET** /api/broadcast | Get official broadcasts
*BroadcastsApi* | [**broadcastsSearch**](docs/Api/BroadcastsApi.md#broadcastssearch) | **GET** /api/broadcast/search | Search broadcasts
*BroadcastsApi* | [**broadcastsTop**](docs/Api/BroadcastsApi.md#broadcaststop) | **GET** /api/broadcast/top | Get paginated top broadcast previews
*BulkPairingsApi* | [**bulkPairingCreate**](docs/Api/BulkPairingsApi.md#bulkpairingcreate) | **POST** /api/bulk-pairing | Create a bulk pairing
*BulkPairingsApi* | [**bulkPairingDelete**](docs/Api/BulkPairingsApi.md#bulkpairingdelete) | **DELETE** /api/bulk-pairing/{id} | Cancel a bulk pairing
*BulkPairingsApi* | [**bulkPairingGet**](docs/Api/BulkPairingsApi.md#bulkpairingget) | **GET** /api/bulk-pairing/{id} | Show a bulk pairing
*BulkPairingsApi* | [**bulkPairingIdGamesGet**](docs/Api/BulkPairingsApi.md#bulkpairingidgamesget) | **GET** /api/bulk-pairing/{id}/games | Export games of a bulk pairing
*BulkPairingsApi* | [**bulkPairingList**](docs/Api/BulkPairingsApi.md#bulkpairinglist) | **GET** /api/bulk-pairing | View your bulk pairings
*BulkPairingsApi* | [**bulkPairingStartClocks**](docs/Api/BulkPairingsApi.md#bulkpairingstartclocks) | **POST** /api/bulk-pairing/{id}/start-clocks | Manually start clocks
*ChallengesApi* | [**adminChallengeTokens**](docs/Api/ChallengesApi.md#adminchallengetokens) | **POST** /api/token/admin-challenge | Admin challenge tokens
*ChallengesApi* | [**challengeAccept**](docs/Api/ChallengesApi.md#challengeaccept) | **POST** /api/challenge/{challengeId}/accept | Accept a challenge
*ChallengesApi* | [**challengeAi**](docs/Api/ChallengesApi.md#challengeai) | **POST** /api/challenge/ai | Challenge the AI
*ChallengesApi* | [**challengeCancel**](docs/Api/ChallengesApi.md#challengecancel) | **POST** /api/challenge/{challengeId}/cancel | Cancel a challenge
*ChallengesApi* | [**challengeCreate**](docs/Api/ChallengesApi.md#challengecreate) | **POST** /api/challenge/{username} | Create a challenge
*ChallengesApi* | [**challengeDecline**](docs/Api/ChallengesApi.md#challengedecline) | **POST** /api/challenge/{challengeId}/decline | Decline a challenge
*ChallengesApi* | [**challengeList**](docs/Api/ChallengesApi.md#challengelist) | **GET** /api/challenge | List your challenges
*ChallengesApi* | [**challengeOpen**](docs/Api/ChallengesApi.md#challengeopen) | **POST** /api/challenge/open | Open-ended challenge
*ChallengesApi* | [**challengeShow**](docs/Api/ChallengesApi.md#challengeshow) | **GET** /api/challenge/{challengeId}/show | Show one challenge
*ChallengesApi* | [**challengeStartClocks**](docs/Api/ChallengesApi.md#challengestartclocks) | **POST** /api/challenge/{gameId}/start-clocks | Start clocks of a game
*ChallengesApi* | [**roundAddTime**](docs/Api/ChallengesApi.md#roundaddtime) | **POST** /api/round/{gameId}/add-time/{seconds} | Add time to the opponent clock
*ExternalEngineApi* | [**apiExternalEngineAcquire**](docs/Api/ExternalEngineApi.md#apiexternalengineacquire) | **POST** /api/external-engine/work | Acquire analysis request
*ExternalEngineApi* | [**apiExternalEngineAnalyse**](docs/Api/ExternalEngineApi.md#apiexternalengineanalyse) | **POST** /api/external-engine/{id}/analyse | Analyse with external engine
*ExternalEngineApi* | [**apiExternalEngineCreate**](docs/Api/ExternalEngineApi.md#apiexternalenginecreate) | **POST** /api/external-engine | Create external engine
*ExternalEngineApi* | [**apiExternalEngineDelete**](docs/Api/ExternalEngineApi.md#apiexternalenginedelete) | **DELETE** /api/external-engine/{id} | Delete external engine
*ExternalEngineApi* | [**apiExternalEngineGet**](docs/Api/ExternalEngineApi.md#apiexternalengineget) | **GET** /api/external-engine/{id} | Get external engine
*ExternalEngineApi* | [**apiExternalEngineList**](docs/Api/ExternalEngineApi.md#apiexternalenginelist) | **GET** /api/external-engine | List external engines
*ExternalEngineApi* | [**apiExternalEnginePut**](docs/Api/ExternalEngineApi.md#apiexternalengineput) | **PUT** /api/external-engine/{id} | Update external engine
*ExternalEngineApi* | [**apiExternalEngineSubmit**](docs/Api/ExternalEngineApi.md#apiexternalenginesubmit) | **POST** /api/external-engine/work/{id} | Answer analysis request
*FIDEApi* | [**fidePlayerGet**](docs/Api/FIDEApi.md#fideplayerget) | **GET** /api/fide/player/{playerId} | Get a FIDE player
*FIDEApi* | [**fidePlayerSearch**](docs/Api/FIDEApi.md#fideplayersearch) | **GET** /api/fide/player | Search FIDE players
*GamesApi* | [**apiAccountPlaying**](docs/Api/GamesApi.md#apiaccountplaying) | **GET** /api/account/playing | Get my ongoing games
*GamesApi* | [**apiExportBookmarks**](docs/Api/GamesApi.md#apiexportbookmarks) | **GET** /api/games/export/bookmarks | Export your bookmarked games
*GamesApi* | [**apiGamesUser**](docs/Api/GamesApi.md#apigamesuser) | **GET** /api/games/user/{username} | Export games of a user
*GamesApi* | [**apiImportedGamesUser**](docs/Api/GamesApi.md#apiimportedgamesuser) | **GET** /api/games/export/imports | Export your imported games
*GamesApi* | [**apiUserCurrentGame**](docs/Api/GamesApi.md#apiusercurrentgame) | **GET** /api/user/{username}/current-game | Export ongoing game of a user
*GamesApi* | [**gameImport**](docs/Api/GamesApi.md#gameimport) | **POST** /api/import | Import one game
*GamesApi* | [**gamePgn**](docs/Api/GamesApi.md#gamepgn) | **GET** /game/export/{gameId} | Export one game
*GamesApi* | [**gamesByIds**](docs/Api/GamesApi.md#gamesbyids) | **POST** /api/stream/games/{streamId} | Stream games by IDs
*GamesApi* | [**gamesByIdsAdd**](docs/Api/GamesApi.md#gamesbyidsadd) | **POST** /api/stream/games/{streamId}/add | Add game IDs to stream
*GamesApi* | [**gamesByUsers**](docs/Api/GamesApi.md#gamesbyusers) | **POST** /api/stream/games-by-users | Stream games of users
*GamesApi* | [**gamesExportIds**](docs/Api/GamesApi.md#gamesexportids) | **POST** /api/games/export/_ids | Export games by IDs
*GamesApi* | [**streamGame**](docs/Api/GamesApi.md#streamgame) | **GET** /api/stream/game/{id} | Stream moves of a game
*MessagingApi* | [**inboxUsername**](docs/Api/MessagingApi.md#inboxusername) | **POST** /inbox/{username} | Send a private message
*OAuthApi* | [**apiToken**](docs/Api/OAuthApi.md#apitoken) | **POST** /api/token | Obtain access token
*OAuthApi* | [**apiTokenDelete**](docs/Api/OAuthApi.md#apitokendelete) | **DELETE** /api/token | Revoke access token
*OAuthApi* | [**oauth**](docs/Api/OAuthApi.md#oauth) | **GET** /oauth | Request authorization code
*OAuthApi* | [**tokenTest**](docs/Api/OAuthApi.md#tokentest) | **POST** /api/token/test | Test multiple OAuth tokens
*OpeningExplorerApi* | [**openingExplorerLichess**](docs/Api/OpeningExplorerApi.md#openingexplorerlichess) | **GET** /lichess | Lichess games
*OpeningExplorerApi* | [**openingExplorerMaster**](docs/Api/OpeningExplorerApi.md#openingexplorermaster) | **GET** /masters | Masters database
*OpeningExplorerApi* | [**openingExplorerMasterGame**](docs/Api/OpeningExplorerApi.md#openingexplorermastergame) | **GET** /master/pgn/{gameId} | OTB master game
*OpeningExplorerApi* | [**openingExplorerPlayer**](docs/Api/OpeningExplorerApi.md#openingexplorerplayer) | **GET** /player | Player games
*PuzzlesApi* | [**apiPuzzleActivity**](docs/Api/PuzzlesApi.md#apipuzzleactivity) | **GET** /api/puzzle/activity | Get your puzzle activity
*PuzzlesApi* | [**apiPuzzleBatchSelect**](docs/Api/PuzzlesApi.md#apipuzzlebatchselect) | **GET** /api/puzzle/batch/{angle} | Get multiple puzzles at once
*PuzzlesApi* | [**apiPuzzleBatchSolve**](docs/Api/PuzzlesApi.md#apipuzzlebatchsolve) | **POST** /api/puzzle/batch/{angle} | Solve multiple puzzles at once
*PuzzlesApi* | [**apiPuzzleDaily**](docs/Api/PuzzlesApi.md#apipuzzledaily) | **GET** /api/puzzle/daily | Get the daily puzzle
*PuzzlesApi* | [**apiPuzzleDashboard**](docs/Api/PuzzlesApi.md#apipuzzledashboard) | **GET** /api/puzzle/dashboard/{days} | Get your puzzle dashboard
*PuzzlesApi* | [**apiPuzzleId**](docs/Api/PuzzlesApi.md#apipuzzleid) | **GET** /api/puzzle/{id} | Get a puzzle by its ID
*PuzzlesApi* | [**apiPuzzleNext**](docs/Api/PuzzlesApi.md#apipuzzlenext) | **GET** /api/puzzle/next | Get a new puzzle
*PuzzlesApi* | [**apiPuzzleReplay**](docs/Api/PuzzlesApi.md#apipuzzlereplay) | **GET** /api/puzzle/replay/{days}/{theme} | Get puzzles to replay
*PuzzlesApi* | [**apiStormDashboard**](docs/Api/PuzzlesApi.md#apistormdashboard) | **GET** /api/storm/dashboard/{username} | Get the storm dashboard of a player
*PuzzlesApi* | [**racerGet**](docs/Api/PuzzlesApi.md#racerget) | **GET** /api/racer/{id} | Get puzzle race results
*PuzzlesApi* | [**racerPost**](docs/Api/PuzzlesApi.md#racerpost) | **POST** /api/racer | Create and join a puzzle race
*RelationsApi* | [**apiUserFollowing**](docs/Api/RelationsApi.md#apiuserfollowing) | **GET** /api/rel/following | Get users followed by the logged in user
*RelationsApi* | [**blockUser**](docs/Api/RelationsApi.md#blockuser) | **POST** /api/rel/block/{username} | Block a player
*RelationsApi* | [**followUser**](docs/Api/RelationsApi.md#followuser) | **POST** /api/rel/follow/{username} | Follow a player
*RelationsApi* | [**unblockUser**](docs/Api/RelationsApi.md#unblockuser) | **POST** /api/rel/unblock/{username} | Unblock a player
*RelationsApi* | [**unfollowUser**](docs/Api/RelationsApi.md#unfollowuser) | **POST** /api/rel/unfollow/{username} | Unfollow a player
*SimulsApi* | [**apiSimul**](docs/Api/SimulsApi.md#apisimul) | **GET** /api/simul | Get current simuls
*StudiesApi* | [**apiStudyChapterTags**](docs/Api/StudiesApi.md#apistudychaptertags) | **POST** /api/study/{studyId}/{chapterId}/tags | Update PGN tags of a study chapter
*StudiesApi* | [**apiStudyImportPGN**](docs/Api/StudiesApi.md#apistudyimportpgn) | **POST** /api/study/{studyId}/import-pgn | Import PGN into a study
*StudiesApi* | [**apiStudyStudyIdChapterIdDelete**](docs/Api/StudiesApi.md#apistudystudyidchapteriddelete) | **DELETE** /api/study/{studyId}/{chapterId} | Delete a study chapter
*StudiesApi* | [**studyAllChaptersHead**](docs/Api/StudiesApi.md#studyallchaptershead) | **HEAD** /api/study/{studyId}.pgn | Study metadata
*StudiesApi* | [**studyAllChaptersPgn**](docs/Api/StudiesApi.md#studyallchapterspgn) | **GET** /api/study/{studyId}.pgn | Export all chapters
*StudiesApi* | [**studyChapterPgn**](docs/Api/StudiesApi.md#studychapterpgn) | **GET** /api/study/{studyId}/{chapterId}.pgn | Export one study chapter
*StudiesApi* | [**studyExportAllPgn**](docs/Api/StudiesApi.md#studyexportallpgn) | **GET** /study/by/{username}/export.pgn | Export all studies of a user
*StudiesApi* | [**studyListMetadata**](docs/Api/StudiesApi.md#studylistmetadata) | **GET** /api/study/by/{username} | List studies of a user
*TVApi* | [**tvChannelFeed**](docs/Api/TVApi.md#tvchannelfeed) | **GET** /api/tv/{channel}/feed | Stream current TV game of a TV channel
*TVApi* | [**tvChannelGames**](docs/Api/TVApi.md#tvchannelgames) | **GET** /api/tv/{channel} | Get best ongoing games of a TV channel
*TVApi* | [**tvChannels**](docs/Api/TVApi.md#tvchannels) | **GET** /api/tv/channels | Get current TV games
*TVApi* | [**tvFeed**](docs/Api/TVApi.md#tvfeed) | **GET** /api/tv/feed | Stream current TV game
*TablebaseApi* | [**antichessAtomic**](docs/Api/TablebaseApi.md#antichessatomic) | **GET** /antichess | Tablebase lookup for Antichess
*TablebaseApi* | [**tablebaseAtomic**](docs/Api/TablebaseApi.md#tablebaseatomic) | **GET** /atomic | Tablebase lookup for Atomic chess
*TablebaseApi* | [**tablebaseStandard**](docs/Api/TablebaseApi.md#tablebasestandard) | **GET** /standard | Tablebase lookup
*TeamsApi* | [**apiTeamArena**](docs/Api/TeamsApi.md#apiteamarena) | **GET** /api/team/{teamId}/arena | Get team Arena tournaments
*TeamsApi* | [**apiTeamSwiss**](docs/Api/TeamsApi.md#apiteamswiss) | **GET** /api/team/{teamId}/swiss | Get team swiss tournaments
*TeamsApi* | [**teamAll**](docs/Api/TeamsApi.md#teamall) | **GET** /api/team/all | Get popular teams
*TeamsApi* | [**teamIdJoin**](docs/Api/TeamsApi.md#teamidjoin) | **POST** /team/{teamId}/join | Join a team
*TeamsApi* | [**teamIdKickUserId**](docs/Api/TeamsApi.md#teamidkickuserid) | **POST** /api/team/{teamId}/kick/{userId} | Kick a user from your team
*TeamsApi* | [**teamIdPmAll**](docs/Api/TeamsApi.md#teamidpmall) | **POST** /team/{teamId}/pm-all | Message all members
*TeamsApi* | [**teamIdQuit**](docs/Api/TeamsApi.md#teamidquit) | **POST** /team/{teamId}/quit | Leave a team
*TeamsApi* | [**teamIdUsers**](docs/Api/TeamsApi.md#teamidusers) | **GET** /api/team/{teamId}/users | Get members of a team
*TeamsApi* | [**teamOfUsername**](docs/Api/TeamsApi.md#teamofusername) | **GET** /api/team/of/{username} | Teams of a player
*TeamsApi* | [**teamRequestAccept**](docs/Api/TeamsApi.md#teamrequestaccept) | **POST** /api/team/{teamId}/request/{userId}/accept | Accept join request
*TeamsApi* | [**teamRequestDecline**](docs/Api/TeamsApi.md#teamrequestdecline) | **POST** /api/team/{teamId}/request/{userId}/decline | Decline join request
*TeamsApi* | [**teamRequests**](docs/Api/TeamsApi.md#teamrequests) | **GET** /api/team/{teamId}/requests | Get join requests
*TeamsApi* | [**teamSearch**](docs/Api/TeamsApi.md#teamsearch) | **GET** /api/team/search | Search teams
*TeamsApi* | [**teamShow**](docs/Api/TeamsApi.md#teamshow) | **GET** /api/team/{teamId} | Get a single team
*TournamentsArenaApi* | [**apiTeamArena**](docs/Api/TournamentsArenaApi.md#apiteamarena) | **GET** /api/team/{teamId}/arena | Get team Arena tournaments
*TournamentsArenaApi* | [**apiTournament**](docs/Api/TournamentsArenaApi.md#apitournament) | **GET** /api/tournament | Get current tournaments
*TournamentsArenaApi* | [**apiTournamentJoin**](docs/Api/TournamentsArenaApi.md#apitournamentjoin) | **POST** /api/tournament/{id}/join | Join an Arena tournament
*TournamentsArenaApi* | [**apiTournamentPost**](docs/Api/TournamentsArenaApi.md#apitournamentpost) | **POST** /api/tournament | Create a new Arena tournament
*TournamentsArenaApi* | [**apiTournamentTeamBattlePost**](docs/Api/TournamentsArenaApi.md#apitournamentteambattlepost) | **POST** /api/tournament/team-battle/{id} | Update a team battle
*TournamentsArenaApi* | [**apiTournamentTerminate**](docs/Api/TournamentsArenaApi.md#apitournamentterminate) | **POST** /api/tournament/{id}/terminate | Terminate an Arena tournament
*TournamentsArenaApi* | [**apiTournamentUpdate**](docs/Api/TournamentsArenaApi.md#apitournamentupdate) | **POST** /api/tournament/{id} | Update an Arena tournament
*TournamentsArenaApi* | [**apiTournamentWithdraw**](docs/Api/TournamentsArenaApi.md#apitournamentwithdraw) | **POST** /api/tournament/{id}/withdraw | Pause or leave an Arena tournament
*TournamentsArenaApi* | [**apiUserNameTournamentCreated**](docs/Api/TournamentsArenaApi.md#apiusernametournamentcreated) | **GET** /api/user/{username}/tournament/created | Get tournaments created by a user
*TournamentsArenaApi* | [**apiUserNameTournamentPlayed**](docs/Api/TournamentsArenaApi.md#apiusernametournamentplayed) | **GET** /api/user/{username}/tournament/played | Get tournaments played by a user
*TournamentsArenaApi* | [**gamesByTournament**](docs/Api/TournamentsArenaApi.md#gamesbytournament) | **GET** /api/tournament/{id}/games | Export games of an Arena tournament
*TournamentsArenaApi* | [**resultsByTournament**](docs/Api/TournamentsArenaApi.md#resultsbytournament) | **GET** /api/tournament/{id}/results | Get results of an Arena tournament
*TournamentsArenaApi* | [**teamsByTournament**](docs/Api/TournamentsArenaApi.md#teamsbytournament) | **GET** /api/tournament/{id}/teams | Get team standing of a team battle
*TournamentsArenaApi* | [**tournament**](docs/Api/TournamentsArenaApi.md#tournament) | **GET** /api/tournament/{id} | Get info about an Arena tournament
*TournamentsSwissApi* | [**apiSwissJoin**](docs/Api/TournamentsSwissApi.md#apiswissjoin) | **POST** /api/swiss/{id}/join | Join a Swiss tournament
*TournamentsSwissApi* | [**apiSwissNew**](docs/Api/TournamentsSwissApi.md#apiswissnew) | **POST** /api/swiss/new/{teamId} | Create a new Swiss tournament
*TournamentsSwissApi* | [**apiSwissScheduleNextRound**](docs/Api/TournamentsSwissApi.md#apiswissschedulenextround) | **POST** /api/swiss/{id}/schedule-next-round | Manually schedule the next round
*TournamentsSwissApi* | [**apiSwissTerminate**](docs/Api/TournamentsSwissApi.md#apiswissterminate) | **POST** /api/swiss/{id}/terminate | Terminate a Swiss tournament
*TournamentsSwissApi* | [**apiSwissUpdate**](docs/Api/TournamentsSwissApi.md#apiswissupdate) | **POST** /api/swiss/{id}/edit | Update a Swiss tournament
*TournamentsSwissApi* | [**apiSwissWithdraw**](docs/Api/TournamentsSwissApi.md#apiswisswithdraw) | **POST** /api/swiss/{id}/withdraw | Pause or leave a swiss tournament
*TournamentsSwissApi* | [**apiTeamSwiss**](docs/Api/TournamentsSwissApi.md#apiteamswiss) | **GET** /api/team/{teamId}/swiss | Get team swiss tournaments
*TournamentsSwissApi* | [**gamesBySwiss**](docs/Api/TournamentsSwissApi.md#gamesbyswiss) | **GET** /api/swiss/{id}/games | Export games of a Swiss tournament
*TournamentsSwissApi* | [**resultsBySwiss**](docs/Api/TournamentsSwissApi.md#resultsbyswiss) | **GET** /api/swiss/{id}/results | Get results of a swiss tournament
*TournamentsSwissApi* | [**swiss**](docs/Api/TournamentsSwissApi.md#swiss) | **GET** /api/swiss/{id} | Get info about a Swiss tournament
*TournamentsSwissApi* | [**swissTrf**](docs/Api/TournamentsSwissApi.md#swisstrf) | **GET** /swiss/{id}.trf | Export TRF of a Swiss tournament
*UsersApi* | [**apiCrosstable**](docs/Api/UsersApi.md#apicrosstable) | **GET** /api/crosstable/{user1}/{user2} | Get crosstable
*UsersApi* | [**apiPlayerAutocomplete**](docs/Api/UsersApi.md#apiplayerautocomplete) | **GET** /api/player/autocomplete | Autocomplete usernames
*UsersApi* | [**apiUser**](docs/Api/UsersApi.md#apiuser) | **GET** /api/user/{username} | Get user public data
*UsersApi* | [**apiUserActivity**](docs/Api/UsersApi.md#apiuseractivity) | **GET** /api/user/{username}/activity | Get user activity
*UsersApi* | [**apiUserPerf**](docs/Api/UsersApi.md#apiuserperf) | **GET** /api/user/{username}/perf/{perf} | Get performance statistics of a user
*UsersApi* | [**apiUserRatingHistory**](docs/Api/UsersApi.md#apiuserratinghistory) | **GET** /api/user/{username}/rating-history | Get rating history of a user
*UsersApi* | [**apiUsers**](docs/Api/UsersApi.md#apiusers) | **POST** /api/users | Get users by ID
*UsersApi* | [**apiUsersStatus**](docs/Api/UsersApi.md#apiusersstatus) | **GET** /api/users/status | Get real-time users status
*UsersApi* | [**player**](docs/Api/UsersApi.md#player) | **GET** /api/player | Get all top 10
*UsersApi* | [**playerTopNbPerfType**](docs/Api/UsersApi.md#playertopnbperftype) | **GET** /api/player/top/{nb}/{perfType} | Get one leaderboard
*UsersApi* | [**readNote**](docs/Api/UsersApi.md#readnote) | **GET** /api/user/{username}/note | Get notes for a user
*UsersApi* | [**streamerLive**](docs/Api/UsersApi.md#streamerlive) | **GET** /api/streamer/live | Get live streamers
*UsersApi* | [**writeNote**](docs/Api/UsersApi.md#writenote) | **POST** /api/user/{username}/note | Add a note for a user

## Models

- [AIOpponent](docs/Model/AIOpponent.md)
- [Account200Response](docs/Model/Account200Response.md)
- [AccountEmail200Response](docs/Model/AccountEmail200Response.md)
- [AccountKid200Response](docs/Model/AccountKid200Response.md)
- [ApiAccountPlaying200Response](docs/Model/ApiAccountPlaying200Response.md)
- [ApiAccountPlaying200ResponseNowPlayingInner](docs/Model/ApiAccountPlaying200ResponseNowPlayingInner.md)
- [ApiAccountPlaying200ResponseNowPlayingInnerOpponent](docs/Model/ApiAccountPlaying200ResponseNowPlayingInnerOpponent.md)
- [ApiBoardSeek200Response](docs/Model/ApiBoardSeek200Response.md)
- [ApiCloudEval404Response](docs/Model/ApiCloudEval404Response.md)
- [ApiExternalEngineAcquire200Response](docs/Model/ApiExternalEngineAcquire200Response.md)
- [ApiExternalEngineAcquireRequest](docs/Model/ApiExternalEngineAcquireRequest.md)
- [ApiExternalEngineAnalyse200Response](docs/Model/ApiExternalEngineAnalyse200Response.md)
- [ApiExternalEngineAnalyse200ResponsePvsInner](docs/Model/ApiExternalEngineAnalyse200ResponsePvsInner.md)
- [ApiExternalEngineAnalyseRequest](docs/Model/ApiExternalEngineAnalyseRequest.md)
- [ApiPlayerAutocomplete200Response](docs/Model/ApiPlayerAutocomplete200Response.md)
- [ApiPlayerAutocomplete200ResponseOneOf](docs/Model/ApiPlayerAutocomplete200ResponseOneOf.md)
- [ApiPuzzleReplay404Response](docs/Model/ApiPuzzleReplay404Response.md)
- [ApiSimul200Response](docs/Model/ApiSimul200Response.md)
- [ApiStreamEvent200Response](docs/Model/ApiStreamEvent200Response.md)
- [ApiToken200Response](docs/Model/ApiToken200Response.md)
- [ApiUsersStatus200ResponseInner](docs/Model/ApiUsersStatus200ResponseInner.md)
- [ArenaPerf](docs/Model/ArenaPerf.md)
- [ArenaPosition](docs/Model/ArenaPosition.md)
- [ArenaRatingObj](docs/Model/ArenaRatingObj.md)
- [ArenaSheet](docs/Model/ArenaSheet.md)
- [ArenaStatus](docs/Model/ArenaStatus.md)
- [ArenaStatusName](docs/Model/ArenaStatusName.md)
- [ArenaTournament](docs/Model/ArenaTournament.md)
- [ArenaTournamentFull](docs/Model/ArenaTournamentFull.md)
- [ArenaTournamentFullDuelsInner](docs/Model/ArenaTournamentFullDuelsInner.md)
- [ArenaTournamentFullDuelsInnerPInner](docs/Model/ArenaTournamentFullDuelsInnerPInner.md)
- [ArenaTournamentFullFeatured](docs/Model/ArenaTournamentFullFeatured.md)
- [ArenaTournamentFullFeaturedC](docs/Model/ArenaTournamentFullFeaturedC.md)
- [ArenaTournamentFullFeaturedWhite](docs/Model/ArenaTournamentFullFeaturedWhite.md)
- [ArenaTournamentFullGreatPlayer](docs/Model/ArenaTournamentFullGreatPlayer.md)
- [ArenaTournamentFullPerf](docs/Model/ArenaTournamentFullPerf.md)
- [ArenaTournamentFullPodiumInner](docs/Model/ArenaTournamentFullPodiumInner.md)
- [ArenaTournamentFullPodiumInnerNb](docs/Model/ArenaTournamentFullPodiumInnerNb.md)
- [ArenaTournamentFullQuote](docs/Model/ArenaTournamentFullQuote.md)
- [ArenaTournamentFullSchedule](docs/Model/ArenaTournamentFullSchedule.md)
- [ArenaTournamentFullSpotlight](docs/Model/ArenaTournamentFullSpotlight.md)
- [ArenaTournamentFullStanding](docs/Model/ArenaTournamentFullStanding.md)
- [ArenaTournamentFullStandingPlayersInner](docs/Model/ArenaTournamentFullStandingPlayersInner.md)
- [ArenaTournamentFullStats](docs/Model/ArenaTournamentFullStats.md)
- [ArenaTournamentMinRatedGames](docs/Model/ArenaTournamentMinRatedGames.md)
- [ArenaTournamentPlayed](docs/Model/ArenaTournamentPlayed.md)
- [ArenaTournamentPlayer](docs/Model/ArenaTournamentPlayer.md)
- [ArenaTournamentSchedule](docs/Model/ArenaTournamentSchedule.md)
- [ArenaTournamentTeamBattle](docs/Model/ArenaTournamentTeamBattle.md)
- [ArenaTournaments](docs/Model/ArenaTournaments.md)
- [BoardGameDrawAcceptParameter](docs/Model/BoardGameDrawAcceptParameter.md)
- [BoardGameStream200Response](docs/Model/BoardGameStream200Response.md)
- [BroadcastByUser](docs/Model/BroadcastByUser.md)
- [BroadcastCustomPointsPerColor](docs/Model/BroadcastCustomPointsPerColor.md)
- [BroadcastCustomScoring](docs/Model/BroadcastCustomScoring.md)
- [BroadcastGameEntry](docs/Model/BroadcastGameEntry.md)
- [BroadcastGroup](docs/Model/BroadcastGroup.md)
- [BroadcastGroupTour](docs/Model/BroadcastGroupTour.md)
- [BroadcastMyRound](docs/Model/BroadcastMyRound.md)
- [BroadcastPgnPush](docs/Model/BroadcastPgnPush.md)
- [BroadcastPgnPushGamesInner](docs/Model/BroadcastPgnPushGamesInner.md)
- [BroadcastPhotosValue](docs/Model/BroadcastPhotosValue.md)
- [BroadcastPlayerEntry](docs/Model/BroadcastPlayerEntry.md)
- [BroadcastPlayerEntryWithFideAndGames](docs/Model/BroadcastPlayerEntryWithFideAndGames.md)
- [BroadcastPlayerEntryWithFideAndGamesAllOfFide](docs/Model/BroadcastPlayerEntryWithFideAndGamesAllOfFide.md)
- [BroadcastPlayerEntryWithFideAndGamesAllOfFideRatings](docs/Model/BroadcastPlayerEntryWithFideAndGamesAllOfFideRatings.md)
- [BroadcastPlayerTiebreak](docs/Model/BroadcastPlayerTiebreak.md)
- [BroadcastPlayerWithFed](docs/Model/BroadcastPlayerWithFed.md)
- [BroadcastPush400Response](docs/Model/BroadcastPush400Response.md)
- [BroadcastRound](docs/Model/BroadcastRound.md)
- [BroadcastRoundGame](docs/Model/BroadcastRoundGame.md)
- [BroadcastRoundGamePlayersInner](docs/Model/BroadcastRoundGamePlayersInner.md)
- [BroadcastRoundInfo](docs/Model/BroadcastRoundInfo.md)
- [BroadcastRoundNew](docs/Model/BroadcastRoundNew.md)
- [BroadcastRoundStudyInfo](docs/Model/BroadcastRoundStudyInfo.md)
- [BroadcastRoundStudyInfoFeatures](docs/Model/BroadcastRoundStudyInfoFeatures.md)
- [BroadcastTiebreakExtendedCode](docs/Model/BroadcastTiebreakExtendedCode.md)
- [BroadcastTop](docs/Model/BroadcastTop.md)
- [BroadcastTopPast](docs/Model/BroadcastTopPast.md)
- [BroadcastTour](docs/Model/BroadcastTour.md)
- [BroadcastTourInfo](docs/Model/BroadcastTourInfo.md)
- [BroadcastWithLastRound](docs/Model/BroadcastWithLastRound.md)
- [BroadcastWithRounds](docs/Model/BroadcastWithRounds.md)
- [BroadcastsByUser200Response](docs/Model/BroadcastsByUser200Response.md)
- [BroadcastsSearch200Response](docs/Model/BroadcastsSearch200Response.md)
- [BulkPairing](docs/Model/BulkPairing.md)
- [BulkPairingGamesInner](docs/Model/BulkPairingGamesInner.md)
- [ChallengeAi201Response](docs/Model/ChallengeAi201Response.md)
- [ChallengeCanceledEvent](docs/Model/ChallengeCanceledEvent.md)
- [ChallengeColor](docs/Model/ChallengeColor.md)
- [ChallengeDeclinedEvent](docs/Model/ChallengeDeclinedEvent.md)
- [ChallengeDeclinedJson](docs/Model/ChallengeDeclinedJson.md)
- [ChallengeEvent](docs/Model/ChallengeEvent.md)
- [ChallengeJson](docs/Model/ChallengeJson.md)
- [ChallengeJsonPerf](docs/Model/ChallengeJsonPerf.md)
- [ChallengeList200Response](docs/Model/ChallengeList200Response.md)
- [ChallengeOpenJson](docs/Model/ChallengeOpenJson.md)
- [ChallengeOpenJsonOpen](docs/Model/ChallengeOpenJsonOpen.md)
- [ChallengeOpenJsonPerf](docs/Model/ChallengeOpenJsonPerf.md)
- [ChallengeStatus](docs/Model/ChallengeStatus.md)
- [ChallengeUser](docs/Model/ChallengeUser.md)
- [ChatLineEvent](docs/Model/ChatLineEvent.md)
- [Clock](docs/Model/Clock.md)
- [CloudEval](docs/Model/CloudEval.md)
- [CloudEvalPvsInner](docs/Model/CloudEvalPvsInner.md)
- [Correspondence](docs/Model/Correspondence.md)
- [Count](docs/Model/Count.md)
- [Crosstable](docs/Model/Crosstable.md)
- [CustomPosition](docs/Model/CustomPosition.md)
- [Error](docs/Model/Error.md)
- [ExternalEngine](docs/Model/ExternalEngine.md)
- [ExternalEngineRegistration](docs/Model/ExternalEngineRegistration.md)
- [ExternalEngineWork](docs/Model/ExternalEngineWork.md)
- [ExternalEngineWorkCommon](docs/Model/ExternalEngineWorkCommon.md)
- [ExternalEngineWorkOneOf](docs/Model/ExternalEngineWorkOneOf.md)
- [ExternalEngineWorkOneOf1](docs/Model/ExternalEngineWorkOneOf1.md)
- [ExternalEngineWorkOneOf2](docs/Model/ExternalEngineWorkOneOf2.md)
- [FIDEPlayer](docs/Model/FIDEPlayer.md)
- [FIDEPlayerPhoto](docs/Model/FIDEPlayerPhoto.md)
- [Featured](docs/Model/Featured.md)
- [FeaturedPlayersInner](docs/Model/FeaturedPlayersInner.md)
- [Fen](docs/Model/Fen.md)
- [GameChatInner](docs/Model/GameChatInner.md)
- [GameColor](docs/Model/GameColor.md)
- [GameCompat](docs/Model/GameCompat.md)
- [GameEventInfo](docs/Model/GameEventInfo.md)
- [GameEventOpponent](docs/Model/GameEventOpponent.md)
- [GameEventPlayer](docs/Model/GameEventPlayer.md)
- [GameFinishEvent](docs/Model/GameFinishEvent.md)
- [GameFullEvent](docs/Model/GameFullEvent.md)
- [GameFullEventClock](docs/Model/GameFullEventClock.md)
- [GameFullEventPerf](docs/Model/GameFullEventPerf.md)
- [GameImport200Response](docs/Model/GameImport200Response.md)
- [GameJson](docs/Model/GameJson.md)
- [GameJsonClock](docs/Model/GameJsonClock.md)
- [GameJsonDivision](docs/Model/GameJsonDivision.md)
- [GameMoveAnalysis](docs/Model/GameMoveAnalysis.md)
- [GameMoveAnalysisJudgment](docs/Model/GameMoveAnalysisJudgment.md)
- [GameOpening](docs/Model/GameOpening.md)
- [GamePlayerUser](docs/Model/GamePlayerUser.md)
- [GamePlayerUserAnalysis](docs/Model/GamePlayerUserAnalysis.md)
- [GamePlayers](docs/Model/GamePlayers.md)
- [GameSource](docs/Model/GameSource.md)
- [GameStartEvent](docs/Model/GameStartEvent.md)
- [GameStateEvent](docs/Model/GameStateEvent.md)
- [GameStateEventExpiration](docs/Model/GameStateEventExpiration.md)
- [GameStatus](docs/Model/GameStatus.md)
- [GameStatusId](docs/Model/GameStatusId.md)
- [GameStatusName](docs/Model/GameStatusName.md)
- [GameStreamGame](docs/Model/GameStreamGame.md)
- [GameStreamGameClock](docs/Model/GameStreamGameClock.md)
- [GameStreamGamePlayers](docs/Model/GameStreamGamePlayers.md)
- [GameStreamGamePlayersWhite](docs/Model/GameStreamGamePlayersWhite.md)
- [Leaderboard](docs/Model/Leaderboard.md)
- [LightUser](docs/Model/LightUser.md)
- [LightUserOnline](docs/Model/LightUserOnline.md)
- [MateVariation](docs/Model/MateVariation.md)
- [MoveStreamEntry](docs/Model/MoveStreamEntry.md)
- [MoveStreamEntryOneOf](docs/Model/MoveStreamEntryOneOf.md)
- [MoveStreamEntryOneOf1](docs/Model/MoveStreamEntryOneOf1.md)
- [NonMateVariation](docs/Model/NonMateVariation.md)
- [NotFound](docs/Model/NotFound.md)
- [OAuthError](docs/Model/OAuthError.md)
- [Ok](docs/Model/Ok.md)
- [OpeningExplorerGamePlayer](docs/Model/OpeningExplorerGamePlayer.md)
- [OpeningExplorerLichess](docs/Model/OpeningExplorerLichess.md)
- [OpeningExplorerLichessGame](docs/Model/OpeningExplorerLichessGame.md)
- [OpeningExplorerLichessHistoryInner](docs/Model/OpeningExplorerLichessHistoryInner.md)
- [OpeningExplorerLichessMovesInner](docs/Model/OpeningExplorerLichessMovesInner.md)
- [OpeningExplorerLichessTopGamesInner](docs/Model/OpeningExplorerLichessTopGamesInner.md)
- [OpeningExplorerMasters](docs/Model/OpeningExplorerMasters.md)
- [OpeningExplorerMastersGame](docs/Model/OpeningExplorerMastersGame.md)
- [OpeningExplorerMastersMovesInner](docs/Model/OpeningExplorerMastersMovesInner.md)
- [OpeningExplorerMastersTopGamesInner](docs/Model/OpeningExplorerMastersTopGamesInner.md)
- [OpeningExplorerOpening](docs/Model/OpeningExplorerOpening.md)
- [OpeningExplorerPlayer](docs/Model/OpeningExplorerPlayer.md)
- [OpeningExplorerPlayerGame](docs/Model/OpeningExplorerPlayerGame.md)
- [OpeningExplorerPlayerMovesInner](docs/Model/OpeningExplorerPlayerMovesInner.md)
- [OpeningExplorerPlayerRecentGamesInner](docs/Model/OpeningExplorerPlayerRecentGamesInner.md)
- [OpponentGoneEvent](docs/Model/OpponentGoneEvent.md)
- [Perf](docs/Model/Perf.md)
- [PerfStat](docs/Model/PerfStat.md)
- [PerfStatPerf](docs/Model/PerfStatPerf.md)
- [PerfStatPerfGlicko](docs/Model/PerfStatPerfGlicko.md)
- [PerfStatStat](docs/Model/PerfStatStat.md)
- [PerfStatStatBestWins](docs/Model/PerfStatStatBestWins.md)
- [PerfStatStatBestWinsResultsInner](docs/Model/PerfStatStatBestWinsResultsInner.md)
- [PerfStatStatCount](docs/Model/PerfStatStatCount.md)
- [PerfStatStatHighest](docs/Model/PerfStatStatHighest.md)
- [PerfStatStatPlayStreak](docs/Model/PerfStatStatPlayStreak.md)
- [PerfStatStatPlayStreakNb](docs/Model/PerfStatStatPlayStreakNb.md)
- [PerfStatStatPlayStreakNbCur](docs/Model/PerfStatStatPlayStreakNbCur.md)
- [PerfStatStatResultStreak](docs/Model/PerfStatStatResultStreak.md)
- [PerfStatStatResultStreakLoss](docs/Model/PerfStatStatResultStreakLoss.md)
- [PerfStatStatResultStreakLossMax](docs/Model/PerfStatStatResultStreakLossMax.md)
- [PerfStatStatResultStreakLossMaxFrom](docs/Model/PerfStatStatResultStreakLossMaxFrom.md)
- [PerfStatStatResultStreakWin](docs/Model/PerfStatStatResultStreakWin.md)
- [PerfStatStatResultStreakWinCur](docs/Model/PerfStatStatResultStreakWinCur.md)
- [PerfStatStatResultStreakWinCurFrom](docs/Model/PerfStatStatResultStreakWinCurFrom.md)
- [PerfStatUser](docs/Model/PerfStatUser.md)
- [PerfType](docs/Model/PerfType.md)
- [Perfs](docs/Model/Perfs.md)
- [PlayTime](docs/Model/PlayTime.md)
- [Player](docs/Model/Player.md)
- [Profile](docs/Model/Profile.md)
- [PuzzleActivity](docs/Model/PuzzleActivity.md)
- [PuzzleActivityPuzzle](docs/Model/PuzzleActivityPuzzle.md)
- [PuzzleAndGame](docs/Model/PuzzleAndGame.md)
- [PuzzleAndGameGame](docs/Model/PuzzleAndGameGame.md)
- [PuzzleAndGameGamePerf](docs/Model/PuzzleAndGameGamePerf.md)
- [PuzzleAndGameGamePlayersInner](docs/Model/PuzzleAndGameGamePlayersInner.md)
- [PuzzleAndGamePuzzle](docs/Model/PuzzleAndGamePuzzle.md)
- [PuzzleBatchSelect](docs/Model/PuzzleBatchSelect.md)
- [PuzzleBatchSolveRequest](docs/Model/PuzzleBatchSolveRequest.md)
- [PuzzleBatchSolveRequestSolutionsInner](docs/Model/PuzzleBatchSolveRequestSolutionsInner.md)
- [PuzzleBatchSolveResponse](docs/Model/PuzzleBatchSolveResponse.md)
- [PuzzleBatchSolveResponseRoundsInner](docs/Model/PuzzleBatchSolveResponseRoundsInner.md)
- [PuzzleDashboard](docs/Model/PuzzleDashboard.md)
- [PuzzleDashboardThemesValue](docs/Model/PuzzleDashboardThemesValue.md)
- [PuzzleGlicko](docs/Model/PuzzleGlicko.md)
- [PuzzleModePerf](docs/Model/PuzzleModePerf.md)
- [PuzzlePerformance](docs/Model/PuzzlePerformance.md)
- [PuzzleRaceResults](docs/Model/PuzzleRaceResults.md)
- [PuzzleRaceResultsPlayersInner](docs/Model/PuzzleRaceResultsPlayersInner.md)
- [PuzzleRaceResultsPuzzlesInner](docs/Model/PuzzleRaceResultsPuzzlesInner.md)
- [PuzzleRacer](docs/Model/PuzzleRacer.md)
- [PuzzleReplay](docs/Model/PuzzleReplay.md)
- [PuzzleReplayAngle](docs/Model/PuzzleReplayAngle.md)
- [PuzzleReplayReplay](docs/Model/PuzzleReplayReplay.md)
- [PuzzleStormDashboard](docs/Model/PuzzleStormDashboard.md)
- [PuzzleStormDashboardDaysInner](docs/Model/PuzzleStormDashboardDaysInner.md)
- [PuzzleStormDashboardHigh](docs/Model/PuzzleStormDashboardHigh.md)
- [RatingHistoryEntry](docs/Model/RatingHistoryEntry.md)
- [RealTime](docs/Model/RealTime.md)
- [ResultsBySwiss200Response](docs/Model/ResultsBySwiss200Response.md)
- [ResultsByTournament200Response](docs/Model/ResultsByTournament200Response.md)
- [Simul](docs/Model/Simul.md)
- [SimulHost](docs/Model/SimulHost.md)
- [SimulVariantsInner](docs/Model/SimulVariantsInner.md)
- [Speed](docs/Model/Speed.md)
- [StreamGame429Response](docs/Model/StreamGame429Response.md)
- [StreamerLive200ResponseInner](docs/Model/StreamerLive200ResponseInner.md)
- [StreamerLive200ResponseInnerAllOfStream](docs/Model/StreamerLive200ResponseInnerAllOfStream.md)
- [StreamerLive200ResponseInnerAllOfStreamer](docs/Model/StreamerLive200ResponseInnerAllOfStreamer.md)
- [StudyImportPgnChapters](docs/Model/StudyImportPgnChapters.md)
- [StudyImportPgnChaptersChaptersInner](docs/Model/StudyImportPgnChaptersChaptersInner.md)
- [StudyImportPgnChaptersChaptersInnerPlayersInner](docs/Model/StudyImportPgnChaptersChaptersInnerPlayersInner.md)
- [StudyMetadata](docs/Model/StudyMetadata.md)
- [SwissStatus](docs/Model/SwissStatus.md)
- [SwissTournament](docs/Model/SwissTournament.md)
- [SwissTournamentClock](docs/Model/SwissTournamentClock.md)
- [SwissTournamentNextRound](docs/Model/SwissTournamentNextRound.md)
- [SwissTournamentStats](docs/Model/SwissTournamentStats.md)
- [SwissUnauthorisedEdit](docs/Model/SwissUnauthorisedEdit.md)
- [TablebaseJson](docs/Model/TablebaseJson.md)
- [TablebaseMove](docs/Model/TablebaseMove.md)
- [Team](docs/Model/Team.md)
- [TeamIdUsers200Response](docs/Model/TeamIdUsers200Response.md)
- [TeamPaginatorJson](docs/Model/TeamPaginatorJson.md)
- [TeamRequest](docs/Model/TeamRequest.md)
- [TeamRequestWithUser](docs/Model/TeamRequestWithUser.md)
- [TeamsByTournament200Response](docs/Model/TeamsByTournament200Response.md)
- [TeamsByTournament200ResponseTeamsInner](docs/Model/TeamsByTournament200ResponseTeamsInner.md)
- [TeamsByTournament200ResponseTeamsInnerPlayersInner](docs/Model/TeamsByTournament200ResponseTeamsInnerPlayersInner.md)
- [Thematic](docs/Model/Thematic.md)
- [TimeControl](docs/Model/TimeControl.md)
- [Timeline](docs/Model/Timeline.md)
- [TimelineEntriesInner](docs/Model/TimelineEntriesInner.md)
- [TimelineEntryBlogPost](docs/Model/TimelineEntryBlogPost.md)
- [TimelineEntryBlogPostData](docs/Model/TimelineEntryBlogPostData.md)
- [TimelineEntryFollow](docs/Model/TimelineEntryFollow.md)
- [TimelineEntryFollowData](docs/Model/TimelineEntryFollowData.md)
- [TimelineEntryForumPost](docs/Model/TimelineEntryForumPost.md)
- [TimelineEntryForumPostData](docs/Model/TimelineEntryForumPostData.md)
- [TimelineEntryGameEnd](docs/Model/TimelineEntryGameEnd.md)
- [TimelineEntryGameEndData](docs/Model/TimelineEntryGameEndData.md)
- [TimelineEntryPlanRenew](docs/Model/TimelineEntryPlanRenew.md)
- [TimelineEntryPlanRenewData](docs/Model/TimelineEntryPlanRenewData.md)
- [TimelineEntryPlanStart](docs/Model/TimelineEntryPlanStart.md)
- [TimelineEntryPlanStartData](docs/Model/TimelineEntryPlanStartData.md)
- [TimelineEntrySimul](docs/Model/TimelineEntrySimul.md)
- [TimelineEntrySimulData](docs/Model/TimelineEntrySimulData.md)
- [TimelineEntryStreamStart](docs/Model/TimelineEntryStreamStart.md)
- [TimelineEntryStreamStartData](docs/Model/TimelineEntryStreamStartData.md)
- [TimelineEntryStudyLike](docs/Model/TimelineEntryStudyLike.md)
- [TimelineEntryStudyLikeData](docs/Model/TimelineEntryStudyLikeData.md)
- [TimelineEntryTeamCreate](docs/Model/TimelineEntryTeamCreate.md)
- [TimelineEntryTeamJoin](docs/Model/TimelineEntryTeamJoin.md)
- [TimelineEntryTeamJoinData](docs/Model/TimelineEntryTeamJoinData.md)
- [TimelineEntryTourJoin](docs/Model/TimelineEntryTourJoin.md)
- [TimelineEntryTourJoinData](docs/Model/TimelineEntryTourJoinData.md)
- [TimelineEntryUblogPost](docs/Model/TimelineEntryUblogPost.md)
- [TimelineEntryUblogPostData](docs/Model/TimelineEntryUblogPostData.md)
- [TimelineEntryUblogPostLike](docs/Model/TimelineEntryUblogPostLike.md)
- [TimelineEntryUblogPostLikeData](docs/Model/TimelineEntryUblogPostLikeData.md)
- [TimelineUsersValue](docs/Model/TimelineUsersValue.md)
- [Title](docs/Model/Title.md)
- [TokenTest200ResponseValue](docs/Model/TokenTest200ResponseValue.md)
- [TokenTest200ResponseValueOneOf](docs/Model/TokenTest200ResponseValueOneOf.md)
- [Top10s](docs/Model/Top10s.md)
- [TopUser](docs/Model/TopUser.md)
- [TopUserPerfsValue](docs/Model/TopUserPerfsValue.md)
- [TvChannels200Response](docs/Model/TvChannels200Response.md)
- [TvFeed](docs/Model/TvFeed.md)
- [TvFeedFeatured](docs/Model/TvFeedFeatured.md)
- [TvFeedFen](docs/Model/TvFeedFen.md)
- [TvGame](docs/Model/TvGame.md)
- [UciVariant](docs/Model/UciVariant.md)
- [Unlimited](docs/Model/Unlimited.md)
- [User](docs/Model/User.md)
- [UserActivity](docs/Model/UserActivity.md)
- [UserActivityCorrespondenceEnds](docs/Model/UserActivityCorrespondenceEnds.md)
- [UserActivityCorrespondenceEndsCorrespondence](docs/Model/UserActivityCorrespondenceEndsCorrespondence.md)
- [UserActivityCorrespondenceGame](docs/Model/UserActivityCorrespondenceGame.md)
- [UserActivityCorrespondenceGameOpponent](docs/Model/UserActivityCorrespondenceGameOpponent.md)
- [UserActivityCorrespondenceGameOpponentOneOf](docs/Model/UserActivityCorrespondenceGameOpponentOneOf.md)
- [UserActivityCorrespondenceGameOpponentOneOf1](docs/Model/UserActivityCorrespondenceGameOpponentOneOf1.md)
- [UserActivityCorrespondenceMoves](docs/Model/UserActivityCorrespondenceMoves.md)
- [UserActivityFollowList](docs/Model/UserActivityFollowList.md)
- [UserActivityFollows](docs/Model/UserActivityFollows.md)
- [UserActivityGames](docs/Model/UserActivityGames.md)
- [UserActivityInterval](docs/Model/UserActivityInterval.md)
- [UserActivityPatron](docs/Model/UserActivityPatron.md)
- [UserActivityPostsInner](docs/Model/UserActivityPostsInner.md)
- [UserActivityPostsInnerPostsInner](docs/Model/UserActivityPostsInnerPostsInner.md)
- [UserActivityPracticeInner](docs/Model/UserActivityPracticeInner.md)
- [UserActivityPuzzles](docs/Model/UserActivityPuzzles.md)
- [UserActivityScore](docs/Model/UserActivityScore.md)
- [UserActivityScoreRp](docs/Model/UserActivityScoreRp.md)
- [UserActivityTeamsInner](docs/Model/UserActivityTeamsInner.md)
- [UserActivityTournaments](docs/Model/UserActivityTournaments.md)
- [UserActivityTournamentsBestInner](docs/Model/UserActivityTournamentsBestInner.md)
- [UserActivityTournamentsBestInnerTournament](docs/Model/UserActivityTournamentsBestInnerTournament.md)
- [UserExtended](docs/Model/UserExtended.md)
- [UserNote](docs/Model/UserNote.md)
- [UserPreferences](docs/Model/UserPreferences.md)
- [UserStreamer](docs/Model/UserStreamer.md)
- [UserStreamerTwitch](docs/Model/UserStreamerTwitch.md)
- [UserStreamerYoutube](docs/Model/UserStreamerYoutube.md)
- [Variant](docs/Model/Variant.md)
- [VariantKey](docs/Model/VariantKey.md)
- [Verdict](docs/Model/Verdict.md)
- [Verdicts](docs/Model/Verdicts.md)

## Authorization

Authentication schemes defined for the API:
### OAuth2

- **Type**: `OAuth`
- **Flow**: `accessCode`
- **Authorization URL**: `https://lichess.org/oauth`
- **Scopes**: 
    - **preference:read**: Read your preferences
    - **preference:write**: Write your preferences
    - **email:read**: Read your email address
    - **engine:read**: Read your external engines
    - **engine:write**: Create, update, delete your external engines
    - **challenge:read**: Read incoming challenges
    - **challenge:write**: Create, accept, decline challenges
    - **challenge:bulk**: Create, delete, query bulk pairings
    - **study:read**: Read private studies and broadcasts
    - **study:write**: Create, update, delete studies and broadcasts
    - **tournament:write**: Create tournaments
    - **racer:write**: Create and join puzzle races
    - **puzzle:read**: Read puzzle activity
    - **puzzle:write**: Write puzzle activity
    - **team:read**: Read private team information
    - **team:write**: Join, leave teams
    - **team:lead**: Manage teams (kick members, send PMs)
    - **follow:read**: Read followed players
    - **follow:write**: Follow and unfollow other players
    - **msg:write**: Send private messages to other players
    - **board:play**: Play with the Board API
    - **bot:play**: Play with the Bot API. Only for [Bot accounts](#tag/bot/post/apibotaccountupgrade)
    - **web:mod**: Use moderator tools (within the bounds of your permissions)

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author

contact@lichess.org

## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `2.0.110`
    - Generator version: `7.18.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`

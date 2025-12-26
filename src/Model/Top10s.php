<?php
/**
 * Top10s
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * Top10s Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class Top10s implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'Top10s';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'bullet' => '\Lichess\Model\TopUser[]',
        'blitz' => '\Lichess\Model\TopUser[]',
        'rapid' => '\Lichess\Model\TopUser[]',
        'classical' => '\Lichess\Model\TopUser[]',
        'ultra_bullet' => '\Lichess\Model\TopUser[]',
        'crazyhouse' => '\Lichess\Model\TopUser[]',
        'chess960' => '\Lichess\Model\TopUser[]',
        'king_of_the_hill' => '\Lichess\Model\TopUser[]',
        'three_check' => '\Lichess\Model\TopUser[]',
        'antichess' => '\Lichess\Model\TopUser[]',
        'atomic' => '\Lichess\Model\TopUser[]',
        'horde' => '\Lichess\Model\TopUser[]',
        'racing_kings' => '\Lichess\Model\TopUser[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'bullet' => null,
        'blitz' => null,
        'rapid' => null,
        'classical' => null,
        'ultra_bullet' => null,
        'crazyhouse' => null,
        'chess960' => null,
        'king_of_the_hill' => null,
        'three_check' => null,
        'antichess' => null,
        'atomic' => null,
        'horde' => null,
        'racing_kings' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'bullet' => false,
        'blitz' => false,
        'rapid' => false,
        'classical' => false,
        'ultra_bullet' => false,
        'crazyhouse' => false,
        'chess960' => false,
        'king_of_the_hill' => false,
        'three_check' => false,
        'antichess' => false,
        'atomic' => false,
        'horde' => false,
        'racing_kings' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'bullet' => 'bullet',
        'blitz' => 'blitz',
        'rapid' => 'rapid',
        'classical' => 'classical',
        'ultra_bullet' => 'ultraBullet',
        'crazyhouse' => 'crazyhouse',
        'chess960' => 'chess960',
        'king_of_the_hill' => 'kingOfTheHill',
        'three_check' => 'threeCheck',
        'antichess' => 'antichess',
        'atomic' => 'atomic',
        'horde' => 'horde',
        'racing_kings' => 'racingKings'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'bullet' => 'setBullet',
        'blitz' => 'setBlitz',
        'rapid' => 'setRapid',
        'classical' => 'setClassical',
        'ultra_bullet' => 'setUltraBullet',
        'crazyhouse' => 'setCrazyhouse',
        'chess960' => 'setChess960',
        'king_of_the_hill' => 'setKingOfTheHill',
        'three_check' => 'setThreeCheck',
        'antichess' => 'setAntichess',
        'atomic' => 'setAtomic',
        'horde' => 'setHorde',
        'racing_kings' => 'setRacingKings'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'bullet' => 'getBullet',
        'blitz' => 'getBlitz',
        'rapid' => 'getRapid',
        'classical' => 'getClassical',
        'ultra_bullet' => 'getUltraBullet',
        'crazyhouse' => 'getCrazyhouse',
        'chess960' => 'getChess960',
        'king_of_the_hill' => 'getKingOfTheHill',
        'three_check' => 'getThreeCheck',
        'antichess' => 'getAntichess',
        'atomic' => 'getAtomic',
        'horde' => 'getHorde',
        'racing_kings' => 'getRacingKings'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('bullet', $data ?? [], null);
        $this->setIfExists('blitz', $data ?? [], null);
        $this->setIfExists('rapid', $data ?? [], null);
        $this->setIfExists('classical', $data ?? [], null);
        $this->setIfExists('ultra_bullet', $data ?? [], null);
        $this->setIfExists('crazyhouse', $data ?? [], null);
        $this->setIfExists('chess960', $data ?? [], null);
        $this->setIfExists('king_of_the_hill', $data ?? [], null);
        $this->setIfExists('three_check', $data ?? [], null);
        $this->setIfExists('antichess', $data ?? [], null);
        $this->setIfExists('atomic', $data ?? [], null);
        $this->setIfExists('horde', $data ?? [], null);
        $this->setIfExists('racing_kings', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['bullet'] === null) {
            $invalidProperties[] = "'bullet' can't be null";
        }
        if ((count($this->container['bullet']) > 10)) {
            $invalidProperties[] = "invalid value for 'bullet', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['bullet']) < 10)) {
            $invalidProperties[] = "invalid value for 'bullet', number of items must be greater than or equal to 10.";
        }

        if ($this->container['blitz'] === null) {
            $invalidProperties[] = "'blitz' can't be null";
        }
        if ((count($this->container['blitz']) > 10)) {
            $invalidProperties[] = "invalid value for 'blitz', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['blitz']) < 10)) {
            $invalidProperties[] = "invalid value for 'blitz', number of items must be greater than or equal to 10.";
        }

        if ($this->container['rapid'] === null) {
            $invalidProperties[] = "'rapid' can't be null";
        }
        if ((count($this->container['rapid']) > 10)) {
            $invalidProperties[] = "invalid value for 'rapid', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['rapid']) < 10)) {
            $invalidProperties[] = "invalid value for 'rapid', number of items must be greater than or equal to 10.";
        }

        if ($this->container['classical'] === null) {
            $invalidProperties[] = "'classical' can't be null";
        }
        if ((count($this->container['classical']) > 10)) {
            $invalidProperties[] = "invalid value for 'classical', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['classical']) < 10)) {
            $invalidProperties[] = "invalid value for 'classical', number of items must be greater than or equal to 10.";
        }

        if ($this->container['ultra_bullet'] === null) {
            $invalidProperties[] = "'ultra_bullet' can't be null";
        }
        if ((count($this->container['ultra_bullet']) > 10)) {
            $invalidProperties[] = "invalid value for 'ultra_bullet', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['ultra_bullet']) < 10)) {
            $invalidProperties[] = "invalid value for 'ultra_bullet', number of items must be greater than or equal to 10.";
        }

        if ($this->container['crazyhouse'] === null) {
            $invalidProperties[] = "'crazyhouse' can't be null";
        }
        if ((count($this->container['crazyhouse']) > 10)) {
            $invalidProperties[] = "invalid value for 'crazyhouse', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['crazyhouse']) < 10)) {
            $invalidProperties[] = "invalid value for 'crazyhouse', number of items must be greater than or equal to 10.";
        }

        if ($this->container['chess960'] === null) {
            $invalidProperties[] = "'chess960' can't be null";
        }
        if ((count($this->container['chess960']) > 10)) {
            $invalidProperties[] = "invalid value for 'chess960', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['chess960']) < 10)) {
            $invalidProperties[] = "invalid value for 'chess960', number of items must be greater than or equal to 10.";
        }

        if ($this->container['king_of_the_hill'] === null) {
            $invalidProperties[] = "'king_of_the_hill' can't be null";
        }
        if ((count($this->container['king_of_the_hill']) > 10)) {
            $invalidProperties[] = "invalid value for 'king_of_the_hill', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['king_of_the_hill']) < 10)) {
            $invalidProperties[] = "invalid value for 'king_of_the_hill', number of items must be greater than or equal to 10.";
        }

        if ($this->container['three_check'] === null) {
            $invalidProperties[] = "'three_check' can't be null";
        }
        if ((count($this->container['three_check']) > 10)) {
            $invalidProperties[] = "invalid value for 'three_check', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['three_check']) < 10)) {
            $invalidProperties[] = "invalid value for 'three_check', number of items must be greater than or equal to 10.";
        }

        if ($this->container['antichess'] === null) {
            $invalidProperties[] = "'antichess' can't be null";
        }
        if ((count($this->container['antichess']) > 10)) {
            $invalidProperties[] = "invalid value for 'antichess', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['antichess']) < 10)) {
            $invalidProperties[] = "invalid value for 'antichess', number of items must be greater than or equal to 10.";
        }

        if ($this->container['atomic'] === null) {
            $invalidProperties[] = "'atomic' can't be null";
        }
        if ((count($this->container['atomic']) > 10)) {
            $invalidProperties[] = "invalid value for 'atomic', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['atomic']) < 10)) {
            $invalidProperties[] = "invalid value for 'atomic', number of items must be greater than or equal to 10.";
        }

        if ($this->container['horde'] === null) {
            $invalidProperties[] = "'horde' can't be null";
        }
        if ((count($this->container['horde']) > 10)) {
            $invalidProperties[] = "invalid value for 'horde', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['horde']) < 10)) {
            $invalidProperties[] = "invalid value for 'horde', number of items must be greater than or equal to 10.";
        }

        if ($this->container['racing_kings'] === null) {
            $invalidProperties[] = "'racing_kings' can't be null";
        }
        if ((count($this->container['racing_kings']) > 10)) {
            $invalidProperties[] = "invalid value for 'racing_kings', number of items must be less than or equal to 10.";
        }

        if ((count($this->container['racing_kings']) < 10)) {
            $invalidProperties[] = "invalid value for 'racing_kings', number of items must be greater than or equal to 10.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets bullet
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getBullet()
    {
        return $this->container['bullet'];
    }

    /**
     * Sets bullet
     *
     * @param \Lichess\Model\TopUser[] $bullet bullet
     *
     * @return self
     */
    public function setBullet($bullet)
    {
        if (is_null($bullet)) {
            throw new \InvalidArgumentException('non-nullable bullet cannot be null');
        }

        if ((count($bullet) > 10)) {
            throw new \InvalidArgumentException('invalid value for $bullet when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($bullet) < 10)) {
            throw new \InvalidArgumentException('invalid length for $bullet when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['bullet'] = $bullet;

        return $this;
    }

    /**
     * Gets blitz
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getBlitz()
    {
        return $this->container['blitz'];
    }

    /**
     * Sets blitz
     *
     * @param \Lichess\Model\TopUser[] $blitz blitz
     *
     * @return self
     */
    public function setBlitz($blitz)
    {
        if (is_null($blitz)) {
            throw new \InvalidArgumentException('non-nullable blitz cannot be null');
        }

        if ((count($blitz) > 10)) {
            throw new \InvalidArgumentException('invalid value for $blitz when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($blitz) < 10)) {
            throw new \InvalidArgumentException('invalid length for $blitz when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['blitz'] = $blitz;

        return $this;
    }

    /**
     * Gets rapid
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getRapid()
    {
        return $this->container['rapid'];
    }

    /**
     * Sets rapid
     *
     * @param \Lichess\Model\TopUser[] $rapid rapid
     *
     * @return self
     */
    public function setRapid($rapid)
    {
        if (is_null($rapid)) {
            throw new \InvalidArgumentException('non-nullable rapid cannot be null');
        }

        if ((count($rapid) > 10)) {
            throw new \InvalidArgumentException('invalid value for $rapid when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($rapid) < 10)) {
            throw new \InvalidArgumentException('invalid length for $rapid when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['rapid'] = $rapid;

        return $this;
    }

    /**
     * Gets classical
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getClassical()
    {
        return $this->container['classical'];
    }

    /**
     * Sets classical
     *
     * @param \Lichess\Model\TopUser[] $classical classical
     *
     * @return self
     */
    public function setClassical($classical)
    {
        if (is_null($classical)) {
            throw new \InvalidArgumentException('non-nullable classical cannot be null');
        }

        if ((count($classical) > 10)) {
            throw new \InvalidArgumentException('invalid value for $classical when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($classical) < 10)) {
            throw new \InvalidArgumentException('invalid length for $classical when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['classical'] = $classical;

        return $this;
    }

    /**
     * Gets ultra_bullet
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getUltraBullet()
    {
        return $this->container['ultra_bullet'];
    }

    /**
     * Sets ultra_bullet
     *
     * @param \Lichess\Model\TopUser[] $ultra_bullet ultra_bullet
     *
     * @return self
     */
    public function setUltraBullet($ultra_bullet)
    {
        if (is_null($ultra_bullet)) {
            throw new \InvalidArgumentException('non-nullable ultra_bullet cannot be null');
        }

        if ((count($ultra_bullet) > 10)) {
            throw new \InvalidArgumentException('invalid value for $ultra_bullet when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($ultra_bullet) < 10)) {
            throw new \InvalidArgumentException('invalid length for $ultra_bullet when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['ultra_bullet'] = $ultra_bullet;

        return $this;
    }

    /**
     * Gets crazyhouse
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getCrazyhouse()
    {
        return $this->container['crazyhouse'];
    }

    /**
     * Sets crazyhouse
     *
     * @param \Lichess\Model\TopUser[] $crazyhouse crazyhouse
     *
     * @return self
     */
    public function setCrazyhouse($crazyhouse)
    {
        if (is_null($crazyhouse)) {
            throw new \InvalidArgumentException('non-nullable crazyhouse cannot be null');
        }

        if ((count($crazyhouse) > 10)) {
            throw new \InvalidArgumentException('invalid value for $crazyhouse when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($crazyhouse) < 10)) {
            throw new \InvalidArgumentException('invalid length for $crazyhouse when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['crazyhouse'] = $crazyhouse;

        return $this;
    }

    /**
     * Gets chess960
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getChess960()
    {
        return $this->container['chess960'];
    }

    /**
     * Sets chess960
     *
     * @param \Lichess\Model\TopUser[] $chess960 chess960
     *
     * @return self
     */
    public function setChess960($chess960)
    {
        if (is_null($chess960)) {
            throw new \InvalidArgumentException('non-nullable chess960 cannot be null');
        }

        if ((count($chess960) > 10)) {
            throw new \InvalidArgumentException('invalid value for $chess960 when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($chess960) < 10)) {
            throw new \InvalidArgumentException('invalid length for $chess960 when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['chess960'] = $chess960;

        return $this;
    }

    /**
     * Gets king_of_the_hill
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getKingOfTheHill()
    {
        return $this->container['king_of_the_hill'];
    }

    /**
     * Sets king_of_the_hill
     *
     * @param \Lichess\Model\TopUser[] $king_of_the_hill king_of_the_hill
     *
     * @return self
     */
    public function setKingOfTheHill($king_of_the_hill)
    {
        if (is_null($king_of_the_hill)) {
            throw new \InvalidArgumentException('non-nullable king_of_the_hill cannot be null');
        }

        if ((count($king_of_the_hill) > 10)) {
            throw new \InvalidArgumentException('invalid value for $king_of_the_hill when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($king_of_the_hill) < 10)) {
            throw new \InvalidArgumentException('invalid length for $king_of_the_hill when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['king_of_the_hill'] = $king_of_the_hill;

        return $this;
    }

    /**
     * Gets three_check
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getThreeCheck()
    {
        return $this->container['three_check'];
    }

    /**
     * Sets three_check
     *
     * @param \Lichess\Model\TopUser[] $three_check three_check
     *
     * @return self
     */
    public function setThreeCheck($three_check)
    {
        if (is_null($three_check)) {
            throw new \InvalidArgumentException('non-nullable three_check cannot be null');
        }

        if ((count($three_check) > 10)) {
            throw new \InvalidArgumentException('invalid value for $three_check when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($three_check) < 10)) {
            throw new \InvalidArgumentException('invalid length for $three_check when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['three_check'] = $three_check;

        return $this;
    }

    /**
     * Gets antichess
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getAntichess()
    {
        return $this->container['antichess'];
    }

    /**
     * Sets antichess
     *
     * @param \Lichess\Model\TopUser[] $antichess antichess
     *
     * @return self
     */
    public function setAntichess($antichess)
    {
        if (is_null($antichess)) {
            throw new \InvalidArgumentException('non-nullable antichess cannot be null');
        }

        if ((count($antichess) > 10)) {
            throw new \InvalidArgumentException('invalid value for $antichess when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($antichess) < 10)) {
            throw new \InvalidArgumentException('invalid length for $antichess when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['antichess'] = $antichess;

        return $this;
    }

    /**
     * Gets atomic
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getAtomic()
    {
        return $this->container['atomic'];
    }

    /**
     * Sets atomic
     *
     * @param \Lichess\Model\TopUser[] $atomic atomic
     *
     * @return self
     */
    public function setAtomic($atomic)
    {
        if (is_null($atomic)) {
            throw new \InvalidArgumentException('non-nullable atomic cannot be null');
        }

        if ((count($atomic) > 10)) {
            throw new \InvalidArgumentException('invalid value for $atomic when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($atomic) < 10)) {
            throw new \InvalidArgumentException('invalid length for $atomic when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['atomic'] = $atomic;

        return $this;
    }

    /**
     * Gets horde
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getHorde()
    {
        return $this->container['horde'];
    }

    /**
     * Sets horde
     *
     * @param \Lichess\Model\TopUser[] $horde horde
     *
     * @return self
     */
    public function setHorde($horde)
    {
        if (is_null($horde)) {
            throw new \InvalidArgumentException('non-nullable horde cannot be null');
        }

        if ((count($horde) > 10)) {
            throw new \InvalidArgumentException('invalid value for $horde when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($horde) < 10)) {
            throw new \InvalidArgumentException('invalid length for $horde when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['horde'] = $horde;

        return $this;
    }

    /**
     * Gets racing_kings
     *
     * @return \Lichess\Model\TopUser[]
     */
    public function getRacingKings()
    {
        return $this->container['racing_kings'];
    }

    /**
     * Sets racing_kings
     *
     * @param \Lichess\Model\TopUser[] $racing_kings racing_kings
     *
     * @return self
     */
    public function setRacingKings($racing_kings)
    {
        if (is_null($racing_kings)) {
            throw new \InvalidArgumentException('non-nullable racing_kings cannot be null');
        }

        if ((count($racing_kings) > 10)) {
            throw new \InvalidArgumentException('invalid value for $racing_kings when calling Top10s., number of items must be less than or equal to 10.');
        }
        if ((count($racing_kings) < 10)) {
            throw new \InvalidArgumentException('invalid length for $racing_kings when calling Top10s., number of items must be greater than or equal to 10.');
        }
        $this->container['racing_kings'] = $racing_kings;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


